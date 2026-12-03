<?php
// Konfigurasi koneksi database + akun login admin.
// Disesuaikan dengan database lokal. Jangan unggah kredensial produksi ke repository publik.
return [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",

    // Akun login (password disimpan sebagai hash, bukan teks biasa)
    // Username: admin | Password: admin123
    "admin_user" => "admin",
    "admin_hash" => '$2y$10$5lcVcpb7dF.Ft253p6twReq5G3ndtHNQ34kGekWH.W3GodOr8QHJC',
];
