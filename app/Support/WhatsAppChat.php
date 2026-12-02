<?php

namespace App\Support;

/**
 * Settings for the floating WhatsApp chat (resources/views/site/partials/whatsapp.blade.php),
 * edited under Dashboard > Settings > WhatsApp chat.
 */
class WhatsAppChat
{
    public const DEFAULT_GREETING = 'Hi there! 👋 How can we help with your custom packaging today?';

    /** Pre-typed in WhatsApp; site.js adds the page the visitor was on. */
    public const PREFILLED_MESSAGE = "Hi! I'm interested in your custom packaging solutions.";

    /** Digits only, as wa.me expects (no "+", spaces or dashes). Empty when not set. */
    public static function number(): string
    {
        return preg_replace('/\D+/', '', (string) sys_settings('whatsapp'));
    }

    public static function greeting(): string
    {
        return trim((string) sys_settings('whatsapp_greeting')) ?: self::DEFAULT_GREETING;
    }

    public static function link(?string $text = null): string
    {
        return 'https://wa.me/' . self::number() . '?text=' . rawurlencode($text ?? self::PREFILLED_MESSAGE);
    }
}
