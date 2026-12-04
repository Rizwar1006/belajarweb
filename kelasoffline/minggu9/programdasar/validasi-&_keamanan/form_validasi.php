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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Validasi</title>
</head>
<body>
    <h1>Formulir Data Diri</h1>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
        <p>Data berhasil dikirim. Terima kasih, <?= $nama ?> (<?= $email ?>).</p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" value="<?= $nama ?>" required>
        </p>
        <p>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="<?= $email ?>" required>
        </p>
        <button type="submit">Kirim</button>
    </form>
</body>
</html>