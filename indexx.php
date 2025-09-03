<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Green API WhatsApp Demo</title>
</head>
<body>
  <h2>Green API WhatsApp Demo</h2>

  <!-- Kirim Pesan Teks -->
  <form action="send_text.php" method="post">
    <h3>Kirim Pesan Teks</h3>
    Nomor (62xxx): <input type="text" name="phone" required><br>
    Pesan: <textarea name="message" required></textarea><br>
    <button type="submit">Kirim Teks</button>
  </form>

  <hr>

  <!-- Kirim File -->
  <form action="send_file.php" method="post" enctype="multipart/form-data">
    <h3>Kirim File</h3>
    Nomor (62xxx): <input type="text" name="phone" required><br>
    File: <input type="file" name="file" required><br>
    <button type="submit">Kirim File</button>
  </form>

  <hr>

  <!-- Blasting Message -->
  <form action="blast.php" method="post">
    <h3>Blasting Message</h3>
    Nomor (pisahkan dengan koma): <input type="text" name="phones" required><br>
    Pesan: <textarea name="message" required></textarea><br>
    <button type="submit">Blast</button>
  </form>

</body>
</html>
