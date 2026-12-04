<?php

function bersihkan($data) {
    return htmlspecialchars(trim($data));
}

$errors = [];
$nama = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama'] ?? '');
    $email = bersihkan($_POST['email'] ?? '');

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    }

    if (empty($email)) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
}