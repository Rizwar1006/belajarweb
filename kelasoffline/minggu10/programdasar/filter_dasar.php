<?php
var_dump(filter_var("budi@kampus.ac.id", FILTER_VALIDATE_EMAIL));
var_dump(filter_var("budi@", FILTER_VALIDATE_EMAIL));

var_dump(filter_var("25", FILTER_VALIDATE_INT));
var_dump(filter_var("25.5", FILTER_VALIDATE_INT));
var_dump(filter_var("0", FILTER_VALIDATE_INT));

var_dump(filter_var("https://php.net", FILTER_VALIDATE_URL));
var_dump(filter_var("php.net", FILTER_VALIDATE_URL));

$hasil = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $angka = $_POST['angka'] ?? '';
    $url = $_POST['url'] ?? '';

    $hasil = [
        'email' => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false,
        'angka' => is_string($angka) && filter_var($angka, FILTER_VALIDATE_INT) !== false,
        'url' => is_string($url) && filter_var($url, FILTER_VALIDATE_URL) !== false,
    ];
}
?>

<h2>Form Validasi Data</h2>
<form method="post" action="">
    <p>
        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" required>
    </p>
    <p>
        <label for="angka">Bilangan bulat:</label><br>
        <input type="text" id="angka" name="angka" required>
    </p>
    <p>
        <label for="url">URL:</label><br>
        <input type="text" id="url" name="url" required>
    </p>
    <button type="submit">Periksa</button>
</form>

<?php if ($hasil !== null): ?>
    <h3>Hasil validasi</h3>
    <ul>
        <li>Email: <?= $hasil['email'] ? 'Valid' : 'Tidak valid' ?></li>
        <li>Bilangan bulat: <?= $hasil['angka'] ? 'Valid' : 'Tidak valid' ?></li>
        <li>URL: <?= $hasil['url'] ? 'Valid' : 'Tidak valid' ?></li>
    </ul>
<?php endif; ?>