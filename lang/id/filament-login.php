<?php

return [
    'title' => 'Masuk ke akun Anda',
    'heading' => 'Masuk',
    'actions' => [
        'register' => [
            'before' => 'atau',
            'label' => 'daftar akun',
        ],
        'request_password_reset' => [
            'label' => 'Lupa password?',
        ],
    ],
    'form' => [
        'email' => [
            'label' => 'Alamat email',
        ],
        'password' => [
            'label' => 'Password',
        ],
        'remember' => [
            'label' => 'Ingat saya',
        ],
        'actions' => [
            'authenticate' => [
                'label' => 'Masuk',
            ],
        ],
    ],
    'messages' => [
        'failed' => 'Data tidak sesuai dengan catatan kami.',
    ],
    'notifications' => [
        'throttled' => [
            'title' => 'Terlalu banyak percobaan masuk',
            'body' => 'Silakan coba lagi dalam :seconds detik.',
        ],
    ],
];
