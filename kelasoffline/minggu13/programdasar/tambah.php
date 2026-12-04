<?php
require_once "koneksi.php";

$jurusanList = ["Teknik Informatika", "Teknik Komputer", "Sistem Informasi"];
$errors = [];
$nim = $nama = $jurusan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? "");
    $nama    = trim($_POST['nama'] ?? "");
    $jurusan = $_POST['jurusan'] ?? "";

    if (!preg_match('/^[0-9]{8,12}$/', $nim)) {
        $errors[] = "NIM harus 8-12 digit angka.";
    }
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 50) {
        $errors[] = "Nama maksimal 50 karakter.";
    }
    if (!in_array($jurusan, $jurusanList, true)) {
        $errors[] = "Pilih jurusan.";
    }

    if (empty($errors)) {
        try {
            $sql  = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $jurusan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Mahasiswa</title></head>
<body>
<h2>Tambah Mahasiswa</h2>
<?php if (!empty($errors)): ?>
  <ul style="color:red">
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" action="">
  NIM:<br><input type="text" name="nim" value="<?= htmlspecialchars($nim) ?>"><br><br>
  Nama:<br><input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>
  Jurusan:<br>
  <select name="jurusan">
    <option value="">-- Pilih --</option>
    <?php foreach ($jurusanList as $j): ?>
      <option <?= $jurusan === $j ? "selected" : "" ?>><?= $j ?></option>
    <?php endforeach; ?>
  </select><br><br>
  <button type="submit">Simpan</button> <a href="index.php">Kembali</a>
</form>
</body>
</html>
