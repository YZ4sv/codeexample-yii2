<?php

return [
    'site' => [
        'type' => 2,
        'description' => 'Site',
    ],
    'user' => [
        'type' => 1,
        'description' => 'User',
    ],
    'guest' => [
        'type' => 1,
        'description' => 'Guest',
        'children' => [
            'user',
            'site',
        ],
    ],
];
