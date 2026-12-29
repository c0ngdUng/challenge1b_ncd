<?php

return [
    'default' => 'private',
    'disks' => [
        'private' => [
            'driver' => 'local',
            'root' => env('PRIVATE_STORAGE_PATH', storage_path('app/private')),
            'visibility' => 'private',
            'throw' => true,
            'serve' => false,
        ],
    ],
    'links' => [],
];
