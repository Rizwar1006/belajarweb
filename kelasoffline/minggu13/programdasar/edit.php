<?php
require_once "koneksi.php";

$jurusanList = ["Teknik Informatika", "Teknik Komputer", "Sistem Informasi"];
$errors = [];

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    exit("ID tidak valid.");
}

// ambil data lama untuk mengisi form
$sql  = "SELECT nim, nama, jurusan FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if ($data === null) {
    exit("Data tidak ditemukan.");
}
$nim = $data['nim']; $nama = $data['nama']; $jurusan = $data['jurusan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? "");
    $nama    = trim($_POST['nama'] ?? "");
    $jurusan = $_POST['jurusan'] ?? "";

    if (!preg_match('/^[0-9]{8,12}$/', $nim)) {
        $errors[] = "NIM harus 8-12 digit angka.";
    }
    if ($nama === "" || mb_strlen($nama) > 50) {
        $errors[] = "Nama wajib diisi, maksimal 50 karakter.";
    }
    if (!in_array($jurusan, $jurusanList, true)) {
        $errors[] = "Pilih jurusan.";
    }

    if (empty($errors)) {
        try {
            $sql  = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama, $jurusan, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=ubah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal diubah.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Mahasiswa</title></head>
<body>
<h2>Edit Mahasiswa</h2>
<?php if (!empty($errors)): ?>
  <ul style="color:red">
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" action="">
  <input type="hidden" name="id" value="<?= (int) $id ?>">
  NIM:<br><input type="text" name="nim" value="<?= htmlspecialchars($nim) ?>"><br><br>
  Nama:<br><input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>
  Jurusan:<br>
  <select name="jurusan">
    <?php foreach ($jurusanList as $j): ?>
      <option <?= $jurusan === $j ? "selected" : "" ?>><?= $j ?></option>
    <?php endforeach; ?>
  </select><br><br>
  <button type="submit">Simpan Perubahan</button> <a href="index.php">Kembali</a>
</form>
</body>
</html>
