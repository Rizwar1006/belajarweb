<?php
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jumlahKarakter(string $value): int
{
    $jumlah = preg_match_all('/[\s\S]/u', $value, $matches);
    return $jumlah === false ? 0 : $jumlah;
}

$nama = '';
$email = '';
$nomorHp = '';
$pesan = '';
$umur = '';
$repoGithub = '';
$kategori = '';
$jenisPeserta = '';
$daftarKategori = [
    'desain-poster' => 'Desain Poster',
    'pemrograman' => 'Pemrograman',
    'karya-tulis' => 'Karya Tulis'
];
$daftarJenisPeserta = [
    'individu' => 'Individu',
    'kelompok' => 'Kelompok'
];
$errors = [];
$dikirim = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($dikirim) {
    $namaInput = $_POST['nama'] ?? '';
    $emailInput = $_POST['email'] ?? '';
    $nomorHpInput = $_POST['nomor_hp'] ?? '';
    $pesanInput = $_POST['pesan'] ?? '';
    $umurInput = $_POST['umur'] ?? '';
    $repoGithubInput = $_POST['repo_github'] ?? '';
    $kategoriInput = $_POST['kategori'] ?? '';
    $jenisPesertaInput = $_POST['jenis_peserta'] ?? '';

    $nama = is_string($namaInput) ? trim($namaInput) : '';
    $email = is_string($emailInput) ? trim($emailInput) : '';
    $nomorHp = is_string($nomorHpInput) ? trim($nomorHpInput) : '';
    $pesan = is_string($pesanInput) ? trim($pesanInput) : '';
    $umur = is_string($umurInput) ? trim($umurInput) : '';
    $repoGithub = is_string($repoGithubInput) ? trim($repoGithubInput) : '';
    $kategori = is_string($kategoriInput) ? $kategoriInput : '';
    $jenisPeserta = is_string($jenisPesertaInput) ? $jenisPesertaInput : '';

    $jumlahNama = jumlahKarakter($nama);
    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    } elseif ($jumlahNama < 3 || $jumlahNama > 50) {
        $errors['nama'] = 'Nama harus terdiri dari 3-50 karakter.';
    }

    if ($email === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (!preg_match('/^08[0-9]{8,11}$/', $nomorHp)) {
        $errors['nomor_hp'] = 'Nomor HP harus diawali 08 dan berisi 10-13 digit.';
    }

    $opsiUmur = ['options' => ['min_range' => 17, 'max_range' => 18]];
    if (filter_var($umur, FILTER_VALIDATE_INT, $opsiUmur) === false) {
        $errors['umur'] = 'Umur harus 17 atau 18 tahun.';
    }

    if (
        $repoGithub !== ''
        && (
            !preg_match(
                '~^https://github\.com/[A-Za-z0-9](?:[A-Za-z0-9-]{0,37}[A-Za-z0-9])?/([A-Za-z0-9._-]+)/?$~i',
                $repoGithub,
                $bagianRepo
            )
            || $bagianRepo[1] === '.'
            || $bagianRepo[1] === '..'
        )
    ) {
        $errors['repo_github'] = 'URL harus berbentuk https://github.com/pemilik/repo.';
    }

    if (!array_key_exists($kategori, $daftarKategori)) {
        $errors['kategori'] = 'Pilih kategori lomba.';
    }

    if (!array_key_exists($jenisPeserta, $daftarJenisPeserta)) {
        $errors['jenis_peserta'] = 'Pilih jenis peserta.';
    }

    $jumlahPesan = jumlahKarakter($pesan);
    if ($pesan === '') {
        $errors['pesan'] = 'Pesan wajib diisi.';
    } elseif ($jumlahPesan < 10) {
        $errors['pesan'] = 'Pesan minimal 10 karakter.';
    }
}

$sukses = $dikirim && empty($errors);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Kontak Registrasi Lomba</title>
</head>
<body>
    <h1>Form Kontak Registrasi Lomba</h1>
    <p>Isi data diri dan pesan Anda.</p>

    <?php if ($sukses): ?>
        <h2>Ringkasan Pesanan</h2>
        <p>Nama: <?= h($nama) ?></p>
        <p>Email: <?= h($email) ?></p>
        <p>Nomor HP: <?= h($nomorHp) ?></p>
        <p>Umur: <?= h($umur) ?> tahun</p>
        <p>URL repositori GitHub: <?= $repoGithub !== '' ? h($repoGithub) : 'Tidak disertakan' ?></p>
        <p>Kategori lomba: <?= h($daftarKategori[$kategori]) ?></p>
        <p>Jenis peserta: <?= h($daftarJenisPeserta[$jenisPeserta]) ?></p>
        <p>Pesan: <?= nl2br(h($pesan)) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= h($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" minlength="3" maxlength="50" value="<?= h($nama) ?>" required>
            <?php if (isset($errors['nama'])): ?><br><small><?= h($errors['nama']) ?></small><?php endif; ?>
        </p>

        <p>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="<?= h($email) ?>" required>
            <?php if (isset($errors['email'])): ?><br><small><?= h($errors['email']) ?></small><?php endif; ?>
        </p>

        <p>
            <label for="nomor_hp">Nomor HP:</label><br>
            <input type="tel" id="nomor_hp" name="nomor_hp" pattern="08[0-9]{8,11}" value="<?= h($nomorHp) ?>" placeholder="08xxxxxxxxxx" required>
            <?php if (isset($errors['nomor_hp'])): ?><br><small><?= h($errors['nomor_hp']) ?></small><?php endif; ?>
        </p>

        <p>
            <label for="umur">Umur (17-18 tahun):</label><br>
            <input type="number" id="umur" name="umur" min="17" max="18" step="1" value="<?= h($umur) ?>" required>
            <?php if (isset($errors['umur'])): ?><br><small><?= h($errors['umur']) ?></small><?php endif; ?>
        </p>

        <p>
            <label for="repo_github">URL repositori GitHub (opsional):</label><br>
            <input type="url" id="repo_github" name="repo_github" value="<?= h($repoGithub) ?>" placeholder="https://github.com/pemilik/repo">
            <?php if (isset($errors['repo_github'])): ?><br><small><?= h($errors['repo_github']) ?></small><?php endif; ?>
        </p>

        <p>
            <label for="kategori">Kategori lomba:</label><br>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($daftarKategori as $kode => $namaKategori): ?>
                    <option value="<?= h($kode) ?>" <?= $kategori === $kode ? 'selected' : '' ?>>
                        <?= h($namaKategori) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['kategori'])): ?><br><small><?= h($errors['kategori']) ?></small><?php endif; ?>
        </p>

        <fieldset>
            <legend>Jenis peserta:</legend>
            <?php foreach ($daftarJenisPeserta as $kode => $labelJenis): ?>
                <label>
                    <input type="radio" name="jenis_peserta" value="<?= h($kode) ?>" <?= $jenisPeserta === $kode ? 'checked' : '' ?> required>
                    <?= h($labelJenis) ?>
                </label><br>
            <?php endforeach; ?>
            <?php if (isset($errors['jenis_peserta'])): ?><small><?= h($errors['jenis_peserta']) ?></small><?php endif; ?>
        </fieldset>

        <p>
            <label for="pesan">Pesan:</label><br>
            <textarea id="pesan" name="pesan" minlength="10" required><?= h($pesan) ?></textarea>
            <?php if (isset($errors['pesan'])): ?><br><small><?= h($errors['pesan']) ?></small><?php endif; ?>
        </p>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>
