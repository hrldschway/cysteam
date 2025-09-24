<?php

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
    | Supported: "pusher", "redis", "log", "null"
    |
    */

  // Default broadcaster. For local LAN websockets set BROADCAST_DRIVER=pusher in .env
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

    'pusher' => [
      'driver' => 'pusher',
      'key' => env('PUSHER_APP_KEY'),
      'secret' => env('PUSHER_APP_SECRET'),
      'app_id' => env('PUSHER_APP_ID'),
      'options' => [
        // Cluster kept for compatibility with Pusher JS API (not used by local websockets server)
        'cluster' => env('PUSHER_APP_CLUSTER', 'mt1'),
        // LAN specific overrides: allows other devices on the network to access via machine IP
        'host' => env('PUSHER_HOST', env('LARAVEL_WEBSOCKETS_HOST', '127.0.0.1')),
        'port' => env('PUSHER_PORT', env('LARAVEL_WEBSOCKETS_PORT', 6001)),
        'scheme' => env('PUSHER_SCHEME', 'http'),
        'useTLS' => env('PUSHER_APP_USETLS', false),
      ],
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
