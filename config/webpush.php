<?php

return [

    /*
    | VAPID key pair identifying this site to browser push services.
    | Generate once with `php artisan webpush:vapid` and keep it: changing
    | the keys invalidates every browser that has turned alerts on.
    */
    'public_key' => env('VAPID_PUBLIC_KEY'),
    'private_key' => env('VAPID_PRIVATE_KEY'),

    // Contact for the push services (a mailto: or https: URL).
    'subject' => env('VAPID_SUBJECT', env('APP_URL')),

    // How long a push service keeps an alert for a browser that isn't
    // running; after this it's dropped rather than delivered late.
    'ttl' => 86400,

    // Only these push services are accepted as subscription endpoints, so a
    // dashboard user can't point the server at an arbitrary URL.
    'allowed_hosts' => [
        'fcm.googleapis.com',          // Chrome, Edge on Android, Opera, Samsung
        'android.googleapis.com',
        'push.services.mozilla.com',   // Firefox (updates.push.services.mozilla.com)
        'push.apple.com',              // Safari (web.push.apple.com)
        'notify.windows.com',          // Edge on Windows (*.notify.windows.com)
    ],

];
