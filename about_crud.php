<?php
// about_crud.php
$grafikData = [
  ["label" => "Januari", "value" => 10],
  ["label" => "Februari", "value" => 20],
  ["label" => "Maret", "value" => 30],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Data Grafik (About)</title>
  <link rel="stylesheet" href="Acces/CSS/style.css">
</head>
<body>
  <h2>Kelola Data Grafik</h2>
  <table border="1" cellpadding="8">
    <tr><th>Bulan</th><th>Nilai</th><th>Aksi</th></tr>
    <?php foreach ($grafikData as $data): ?>
    <tr>
      <td><?= $data['label'] ?></td>
      <td><?= $data['value'] ?></td>
      <td>
        <button>Ubah</button>
        <button>Hapus</button>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <br>
  <form method="POST">
    <input type="text" name="label" placeholder="Nama Bulan" required>
    <input type="number" name="value" placeholder="Nilai" required>
    <button type="submit">Tambah Data</button>
  </form>
</body>
</html>
