<?php
    return [
    'Authentication' => [
        'default' => [
            'authenticators' => [
                'Authentication.Session',
                'Authentication.Form' => [
                    'fields' => [
                        'username' => 'username',
                        'password' => 'password',
                    ],
                    'loginUrl' => '/users/login',
                ],
            ],
            'identifiers' => [
                'Authentication.Password' => [
                    'fields' => [
                        'username' => 'username',
                        'password' => 'password',
                    ],
                ],
            ],
        ],
    ],
];
