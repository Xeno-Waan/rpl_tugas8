<?php
// Fungsi untuk mengecek login user
// ============================================
// Sistem Login Sederhana
// Dibuat oleh: Muhammad Ikhwan Manshur
// Mata Kuliah: Rekayasa Perangkat Lunak
// ============================================

// Data akun (biasanya dari database, tapi di sini statis)
$akun = [
    "username" => "admin",
    "password" => "12345"
];

// Simulasi input dari user (bisa diganti $_POST jika pakai form)
$userInput = "admin";
$passInput = "12345";

// Fungsi untuk memeriksa login
function cekLogin($user, $pass, $akun)
{
    if ($user === $akun["username"] && $pass === $akun["password"]) {
        return "Login Berhasil! Selamat datang, $user 👋";
    } else {
        return "Login Gagal! Username atau Password salah ❌";
    }
}

// Panggil fungsi login dan tampilkan hasilnya
echo cekLogin($userInput, $passInput, $akun);
?>
