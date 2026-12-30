<?php

// Login aplikasi ini memakai session sendiri. Guard bawaan tetap harus ada
// karena driver session "database" memanggilnya saat menyimpan session.
return [
    'defaults' => ['guard' => 'web', 'passwords' => 'users'],
    'guards' => ['web' => ['driver' => 'session', 'provider' => 'users']],
    'providers' => ['users' => ['driver' => 'database', 'table' => 'admin']],
];
