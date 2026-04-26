<?php

/*
 * FILE: config/fremnet.php
 * Konfigurasi khusus untuk project Fremnet.
 */

return [

    /*
     * Nama dan deskripsi website
     */
    'name'        => env('APP_NAME', 'Fremnet'),
    'description' => 'Koleksi foto HD berkualitas tinggi',

    /*
     * Batasan upload foto
     */
    'upload' => [
        'max_size_mb'  => 20,                          // maksimal ukuran file (MB)
        'allowed_mime' => ['image/jpeg', 'image/png', 'image/webp'],
        'min_width'    => 800,                          // minimal lebar (pixel)
        'min_height'   => 600,                          // minimal tinggi (pixel)
    ],

    /*
     * Ukuran versi gambar yang dihasilkan
     */
    'image_sizes' => [
        'thumb'  => ['width' => 400,  'height' => 300],
        'medium' => ['width' => 1280, 'height' => null], // height otomatis
    ],

    /*
     * Pagination
     */
    'per_page' => [
        'photos'     => 24,
        'admin_list' => 20,
    ],

];
