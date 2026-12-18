<?php

namespace App\Support\WebPush;

use InvalidArgumentException;
use RuntimeException;

/**
 * The two pieces of cryptography Web Push needs, on top of PHP's OpenSSL:
 *
 *  - VAPID (RFC 8292): an ES256 JWT proving the message comes from the
 *    holder of the key pair whose public half the browser subscribed with.
 *  - Message encryption (RFC 8291, "aes128gcm" content coding, RFC 8188):
 *    the payload is encrypted to the browser's subscription keys, so the
 *    push service (Google, Mozilla, Apple) can't read it.
 *
 * Written in-house because minishlink/web-push 9+ needs brick/math >= 0.12,
 * which Laravel 9 doesn't allow, and v8 depends on web-token 3.x, which has
 * open security advisories.
 *
 * Keys travel as unpadded base64url: public keys as the 65-byte uncompressed
 * P-256 point, the VAPID private key as the raw 32-byte scalar — the same
 * format every other Web Push tool uses, so keys are interchangeable.
 */
final class WebPushCrypto
{
    // DER prefixes for a P-256 SubjectPublicKeyInfo and an ECPrivateKey; the
    // raw key bytes are appended to make something OpenSSL can load.
    private const SPKI_PREFIX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';
    private const EC_PRIVATE_PREFIX = '30770201010420';
    private const EC_PRIVATE_MIDDLE = 'a00a06082a8648ce3d030107a144034200';

    public const RECORD_SIZE = 4096;

    /**
     * @return array{publicKey: string, privateKey: string} base64url-encoded
     */
    public static function createVapidKeys(): array
    {
        [$d, $point] = self::newKeyPair();

        return ['publicKey' => self::b64uEncode($point), 'privateKey' => self::b64uEncode($d)];
    }

    /**
     * The value of the Authorization header for a push sent to $endpoint.
     */
    public static function vapidAuthorization(string $endpoint, string $publicKey, string $privateKey, string $subject, int $expiresAt): string
    {
        $point = self::decodePoint($publicKey, 'VAPID public key');
        $d = self::b64uDecode($privateKey);

        if ($d === false || strlen($d) !== 32) {
            throw new InvalidArgumentException('VAPID private key must be 32 bytes of base64url.');
        }

        $header = self::b64uEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $claims = self::b64uEncode(json_encode([
            'aud' => self::audience($endpoint),
            'exp' => $expiresAt,
            'sub' => $subject,
        ], JSON_UNESCAPED_SLASHES));

        $signingInput = $header . '.' . $claims;

        if (! openssl_sign($signingInput, $der, self::privateKeyPem($d, $point), OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Could not sign the VAPID token: ' . openssl_error_string());
        }

        $jwt = $signingInput . '.' . self::b64uEncode(self::derSignatureToRaw($der));

        return 'vapid t=' . $jwt . ', k=' . $publicKey;
    }

    /**
     * Encrypt $payload for one subscription (RFC 8291 §3.4), returning the
     * full request body: header (salt, record size, sender key) + ciphertext.
     *
     * $salt and $senderKeys exist for tests; leave them null in real use.
     *
     * @param  array{0: string, 1: string}|null  $senderKeys  [raw d, raw point]
     */
    public static function encrypt(string $payload, string $userPublicKey, string $userAuth, ?string $salt = null, ?array $senderKeys = null): string
    {
        $uaPublic = self::decodePoint($userPublicKey, 'subscription p256dh key');
        $authSecret = self::b64uDecode($userAuth);

        if ($authSecret === false || strlen($authSecret) !== 16) {
            throw new InvalidArgumentException('Subscription auth secret must be 16 bytes of base64url.');
        }

        // Payload + the 0x02 "last record" delimiter must fit one record with the 16-byte tag.
        if (strlen($payload) + 1 + 16 > self::RECORD_SIZE - 86) {
            throw new InvalidArgumentException('Push payload is too large.');
        }

        [$asD, $asPublic] = $senderKeys ?? self::newKeyPair();
        $salt ??= random_bytes(16);

        $ecdhSecret = openssl_pkey_derive(self::publicKeyPem($uaPublic), self::privateKeyPem($asD, $asPublic), 32);

        if ($ecdhSecret === false) {
            throw new RuntimeException('ECDH failed: ' . openssl_error_string());
        }

        // RFC 8291 §3.3-3.4, written as HKDF-Extract / single-block HKDF-Expand.
        $prkKey = hash_hmac('sha256', $ecdhSecret, $authSecret, true);
        $keyInfo = "WebPush: info\x00" . $uaPublic . $asPublic;
        $ikm = hash_hmac('sha256', $keyInfo . "\x01", $prkKey, true);

        $prk = hash_hmac('sha256', $ikm, $salt, true);
        $cek = substr(hash_hmac('sha256', "Content-Encoding: aes128gcm\x00\x01", $prk, true), 0, 16);
        $nonce = substr(hash_hmac('sha256', "Content-Encoding: nonce\x00\x01", $prk, true), 0, 12);

        $ciphertext = openssl_encrypt($payload . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);

        if ($ciphertext === false) {
            throw new RuntimeException('Payload encryption failed: ' . openssl_error_string());
        }

        return $salt . pack('N', self::RECORD_SIZE) . chr(strlen($asPublic)) . $asPublic . $ciphertext . $tag;
    }

    /**
     * True for a well-formed subscription key pair (65-byte point, 16-byte secret).
     */
    public static function validSubscriptionKeys(mixed $p256dh, mixed $auth): bool
    {
        if (! is_string($p256dh) || ! is_string($auth)) {
            return false;
        }

        $point = self::b64uDecode($p256dh);
        $secret = self::b64uDecode($auth);

        return $point !== false && strlen($point) === 65 && $point[0] === "\x04"
            && $secret !== false && strlen($secret) === 16;
    }

    public static function b64uEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public static function b64uDecode(string $value): string|false
    {
        // Browsers send unpadded base64url; tolerate padded and standard base64 too.
        $value = strtr(rtrim($value, '='), '-_', '+/');

        if ($value === '' || preg_match('/[^A-Za-z0-9+\/]/', $value)) {
            return false;
        }

        return base64_decode($value . str_repeat('=', (4 - strlen($value) % 4) % 4), true);
    }

    /**
     * scheme://host[:port] of the push endpoint — the JWT "aud" claim.
     */
    public static function audience(string $endpoint): string
    {
        $parts = parse_url($endpoint);

        if (empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Push endpoint is not an absolute URL.');
        }

        return $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }

    /**
     * @return array{0: string, 1: string} [raw 32-byte d, raw 65-byte point]
     */
    private static function newKeyPair(): array
    {
        $key = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);

        if ($key === false) {
            throw new RuntimeException('Could not create a P-256 key: ' . openssl_error_string());
        }

        $ec = openssl_pkey_get_details($key)['ec'];
        $pad = fn (string $bytes) => str_pad($bytes, 32, "\x00", STR_PAD_LEFT);

        return [$pad($ec['d']), "\x04" . $pad($ec['x']) . $pad($ec['y'])];
    }

    private static function decodePoint(string $value, string $what): string
    {
        $point = self::b64uDecode($value);

        if ($point === false || strlen($point) !== 65 || $point[0] !== "\x04") {
            throw new InvalidArgumentException("The {$what} is not an uncompressed P-256 point.");
        }

        return $point;
    }

    private static function publicKeyPem(string $point): string
    {
        return self::pem('PUBLIC KEY', hex2bin(self::SPKI_PREFIX) . $point);
    }

    private static function privateKeyPem(string $d, string $point): string
    {
        return self::pem('EC PRIVATE KEY', hex2bin(self::EC_PRIVATE_PREFIX) . $d . hex2bin(self::EC_PRIVATE_MIDDLE) . $point);
    }

    private static function pem(string $label, string $der): string
    {
        return "-----BEGIN {$label}-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END {$label}-----\n";
    }

    /**
     * OpenSSL returns ECDSA signatures as DER SEQUENCE { INTEGER r, INTEGER s };
     * JWS wants the two integers as fixed 32-byte big-endian values (r || s).
     */
    private static function derSignatureToRaw(string $der): string
    {
        $offset = 2; // SEQUENCE tag + one-byte length (a P-256 signature is < 128 bytes)
        $raw = '';

        for ($i = 0; $i < 2; $i++) {
            if (($der[$offset] ?? null) !== "\x02") {
                throw new RuntimeException('Unexpected ECDSA signature encoding.');
            }

            $length = ord($der[$offset + 1]);
            $integer = ltrim(substr($der, $offset + 2, $length), "\x00");
            $raw .= str_pad($integer, 32, "\x00", STR_PAD_LEFT);
            $offset += 2 + $length;
        }

        return $raw;
    }
}
