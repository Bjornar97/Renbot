<?php

/*
| Server-side broadcasting talks to the Reverb container directly. Browser
| clients authenticate against the public endpoint via VITE_REVERB_*, so a
| restarting proxy or edge can no longer fail queued broadcasts.
*/
$reverbInternalHost = env('REVERB_SERVER_HOST');

$reverbHost = $reverbInternalHost ?: env('REVERB_HOST');
$reverbPort = $reverbInternalHost ? env('REVERB_SERVER_PORT', 8080) : env('REVERB_PORT', 443);
$reverbScheme = $reverbInternalHost ? env('REVERB_SERVER_SCHEME', 'http') : env('REVERB_SCHEME', 'https');

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | This option controls the default broadcaster that will be used by the
    | framework when an event needs to be broadcast. You may set this to
    | any of the connections defined in the "connections" array below.
    |
    | Supported: "pusher", "ably", "redis", "log", "null"
    |
    */

    'default' => env('BROADCAST_DRIVER', 'null'),

    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the broadcast connections that will be used
    | to broadcast events to other systems or over websockets. Samples of
    | each available type of connection are provided inside this array.
    |
    */

    'connections' => [
        'reverb' => [
            'driver' => 'reverb',
            'key' => env('REVERB_APP_KEY'),
            'secret' => env('REVERB_APP_SECRET'),
            'app_id' => env('REVERB_APP_ID'),
            'options' => [
                'host' => $reverbHost,
                'port' => $reverbPort,
                'scheme' => $reverbScheme,
                'useTLS' => $reverbScheme === 'https',
            ],
            'client_options' => [
                // Guzzle client options: https://docs.guzzlephp.org/en/stable/request-options.html
            ],
        ],

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('VITE_BROADCASTING_APP_KEY'),
            'secret' => env('VITE_BROADCASTING_APP_SECRET'),
            'app_id' => env('VITE_BROADCASTING_APP_ID'),
            'options' => [
                'host' => env('VITE_BROADCASTING_HOST') ?: 'api-'.env('VITE_BROADCASTING_APP_CLUSTER', 'mt1').'.pusher.com',
                'port' => env('VITE_BROADCASTING_PORT', 443),
                'scheme' => env('VITE_BROADCASTING_SCHEME', 'https'),
                'encrypted' => true,
                'useTLS' => env('VITE_BROADCASTING_SCHEME', 'https') === 'https',
            ],
            'client_options' => [
                // Guzzle client options: https://docs.guzzlephp.org/en/stable/request-options.html
            ],
        ],

        'ably' => [
            'driver' => 'ably',
            'key' => env('ABLY_KEY'),
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],

    ],

];
