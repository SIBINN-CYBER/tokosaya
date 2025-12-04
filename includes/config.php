<?php
// File: includes/config.php

// Payment Methods Configuration
// This array holds the details for the payment methods available.
// You can easily add, remove, or edit payment methods here.
$payment_methods = [
    'bca' => [
        'name' => 'Transfer Bank BCA',
        'image' => 'assets/img/bca.jpg',
        'details' => 'No. Rek: 1234567890<br>A/N: Admin BinnMart'
    ],
    'bri' => [
        'name' => 'Transfer Bank BRI',
        'image' => 'assets/img/bri.jpg',
        'details' => 'No. Rek: 0987654321<br>A/N: Admin BinnMart'
    ],
    'dana' => [
        'name' => 'DANA',
        'image' => 'assets/img/dana.jpg',
        'details' => 'No. HP: 081234567890<br>A/N: Admin BinnMart'
    ],
    'cod' => [
        'name' => 'Cash on Delivery (COD)',
        'image' => 'assets/img/cod.jpg',
        'details' => 'Bayar tunai saat kurir tiba di tempat Anda.'
    ]
];
?>
