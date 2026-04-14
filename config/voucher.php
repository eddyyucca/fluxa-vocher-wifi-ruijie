<?php

return [
    'admin_password' => env('VOUCHER_ADMIN_PASSWORD', 'EXTRAJOSS'),
    'plans' => [
        '3_hari' => [
            'name' => 'Voucher 3 Hari',
            'days' => 3,
            'price' => 15000,
        ],
        '7_hari' => [
            'name' => 'Voucher 7 Hari',
            'days' => 7,
            'price' => 30000,
        ],
        '30_hari' => [
            'name' => 'Voucher 30 Hari',
            'days' => 30,
            'price' => 100000,
        ],
    ],
];
