<?php
require_once "koneksi.php";

$sql    = "SELECT id, nim, nama, jurusan FROM mahasiswa ORDER BY nama";
$hasil  = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

$pesanList = [
    "tambah" => "Data berhasil ditambahkan.",
    "ubah"   => "Data berhasil diubah.",
    "hapus"  => "Data berhasil dihapus.",
];
$pesan = $pesanList[$_GET['pesan'] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Mahasiswa</title></head>
<body>
<h2>Data Mahasiswa</h2>
<?php if ($pesan !== ""): ?>
  <p style="color:green"><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>
<p><a href="tambah.php">+ Tambah Mahasiswa</a></p>

<?php if ($jumlah === 0): ?>
  <p>Belum ada data.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>
    <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($m['nim']) ?></td>
        <td><?= htmlspecialchars($m['nama']) ?></td>
        <td><?= htmlspecialchars($m['jurusan']) ?></td>
        <td>
          <a href="edit.php?id=<?= (int) $m['id'] ?>">Edit</a>
          <form method="post" action="hapus.php" style="display:inline"
                onsubmit="return confirm('Yakin hapus data ini?')">
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php endif; ?>
</body>
</html>
