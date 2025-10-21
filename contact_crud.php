<?php
// contact_crud.php
$contactData = [
  "judul" => "Hubungi Kami",
  "paragraf" => "Kami siap membantu Anda kapan saja melalui kontak berikut."
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Data Contact</title>
  <link rel="stylesheet" href="Acces/CSS/style.css">
</head>
<body>
  <h2>Kelola Data Contact</h2>
  <form method="POST">
    <label>Judul:</label><br>
    <input type="text" name="judul" value="<?= $contactData['judul'] ?>" required><br><br>

    <label>Paragraf:</label><br>
    <textarea name="paragraf" rows="5" required><?= $contactData['paragraf'] ?></textarea><br><br>

    <button type="submit">Simpan Perubahan</button>
  </form>
</body>
</html>
