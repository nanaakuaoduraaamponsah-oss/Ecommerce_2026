<?php
$isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);

$shared = [
    'paystack_secret' => 'sk_test_7238241e91d90e630f4f79fc2fde36297dc15c08',
];

if ($isLocal) {
    return $shared + [
        'host'     => 'localhost',
        'port'     => 3306,
        'database' => 'quickbites_local',
        'username' => 'root',
        'password' => '',
        'base_url' => '',
    ];
}

return $shared + [
    'host'     => 'localhost',
    'port'     => 3306,
    'database' => 'ecommerce_2026A_akua_amponsah',
    'username' => 'akua.amponsah',
    'password' => 'amponsah27',
    'base_url' => '/~akua.amponsah/ecommerce-class/quick-bites',
];