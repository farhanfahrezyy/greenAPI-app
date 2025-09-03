<?php
include 'greenapi.php';

$response = null;
$api = new GreenAPI();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    if (isset($_POST['checkStatus'])) {
        $response = $api->getStatus();
    } elseif (isset($_POST['sendText'])) {
        $response = $api->sendMessage($phone, $message);
    } elseif (isset($_POST['sendFile']) && isset($_FILES['file'])) {
        $tmp = $_FILES['file']['tmp_name'];
        $response = $api->sendFile($phone, $tmp, $message);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Green API Dashboard</title>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
    <h1 class="text-2xl font-bold mb-6 text-green-600">Green API Dashboard</h1>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <input type="text" name="phone" placeholder="62xxxxxxxxxx" class="w-full border p-2 rounded" required>
      <textarea name="message" placeholder="Pesan..." class="w-full border p-2 rounded"></textarea>
      <input type="file" name="file" class="w-full">

      <div class="flex gap-2">
        <button name="checkStatus" class="px-4 py-2 bg-blue-500 text-white rounded">Cek Status</button>
        <button name="sendText" class="px-4 py-2 bg-green-500 text-white rounded">Kirim Teks</button>
        <button name="sendFile" class="px-4 py-2 bg-purple-500 text-white rounded">Kirim File</button>
      </div>
    </form>

    <?php if ($response): ?>
      <div class="mt-6 p-4 bg-gray-50 border rounded">
        <h2 class="font-semibold">Response:</h2>
        <pre class="text-sm text-gray-700"><?php echo json_encode($response, JSON_PRETTY_PRINT); ?></pre>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
