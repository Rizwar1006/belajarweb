<?php
$daftarMenu = [
    'ayam-geprek' => 'Ayam Geprek',
    'nasi-goreng' => 'Nasi Goreng',
    'mie-goreng' => 'Mie Goreng'
];

$daftarPedas = [
    'tidak-pedas' => 'Tidak pedas',
    'sedang' => 'Sedang',
    'pedas' => 'Pedas'
];

$daftarTopping = [
    'telur' => 'Telur',
    'keju' => 'Keju',
    'sosis' => 'Sosis'
];

$nama = '';
$menu = '';
$pedas = '';
$topping = [];
$errors = [];
$dikirim = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($dikirim) {
    $namaInput = $_POST['nama'] ?? '';
    $menu = $_POST['menu'] ?? '';
    $pedas = $_POST['pedas'] ?? '';
    $topping = $_POST['topping'] ?? [];

    $nama = is_string($namaInput) ? trim($namaInput) : '';
    $menu = is_string($menu) ? $menu : '';
    $pedas = is_string($pedas) ? $pedas : '';
    if (!is_array($topping)) {
        $topping = [];
    }
    $topping = array_values(array_intersect(
        array_filter($topping, 'is_string'),
        array_keys($daftarTopping)
    ));

    if ($nama === '') {
        $errors[] = 'Nama pemesan wajib diisi.';
    }
    if (!array_key_exists($menu, $daftarMenu)) {
        $errors[] = 'Silakan pilih menu.';
    }
    if (!array_key_exists($pedas, $daftarPedas)) {
        $errors[] = 'Silakan pilih tingkat pedas.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Makanan</title>
</head>
<body>
    <h1>Pesan Makanan</h1>

    <?php if ($dikirim && empty($errors)): ?>
        <h2>Ringkasan Pesanan</h2>
        <p>Nama pemesan: <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Menu: <?= htmlspecialchars($daftarMenu[$menu], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Tingkat pedas: <?= htmlspecialchars($daftarPedas[$pedas], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Topping:
            <?php
            $namaTopping = array_map(
                function ($kode) use ($daftarTopping) {
                    return $daftarTopping[$kode];
                },
                $topping
            );
            echo htmlspecialchars($namaTopping ? implode(', ', $namaTopping) : 'Tanpa topping', ENT_QUOTES, 'UTF-8');
            ?>
        </p>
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
            <label for="nama">Nama pemesan:</label><br>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>

        <p>
            <label for="menu">Pilihan menu:</label><br>
            <select id="menu" name="menu" required>
                <option value="">-- Pilih menu --</option>
                <?php foreach ($daftarMenu as $kode => $namaMenu): ?>
                    <option value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?>" <?= $menu === $kode ? 'selected' : '' ?>>
                        <?= htmlspecialchars($namaMenu, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <fieldset>
            <legend>Tingkat pedas:</legend>
            <?php foreach ($daftarPedas as $kode => $label): ?>
                <label>
                    <input type="radio" name="pedas" value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?>" <?= $pedas === $kode ? 'checked' : '' ?> required>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </label><br>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Topping (boleh pilih lebih dari satu):</legend>
            <?php foreach ($daftarTopping as $kode => $label): ?>
                <label>
                    <input type="checkbox" name="topping[]" value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($kode, $topping, true) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </label><br>
            <?php endforeach; ?>
        </fieldset>

        <p><button type="submit">Buat Pesanan</button></p>
    </form>
</body>
</html>
