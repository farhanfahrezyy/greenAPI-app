<?php
$config = include("config.php");
$idInstance = $config["idInstance"];
$apiToken   = $config["apiToken"];

$phone = $_POST['phone'];
$message = $_POST['message'];

$url = "https://api.green-api.com/waInstance{$idInstance}/SendMessage/{$apiToken}";

$data = [
    "chatId" => $phone . "@c.us",
    "message" => $message
];

$options = [
    "http" => [
        "header"  => "Content-Type: application/json\r\n",
        "method"  => "POST",
        "content" => json_encode($data),
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

file_put_contents("logs.txt", date('Y-m-d H:i:s')." TEXT to $phone: $message\n", FILE_APPEND);

echo "Pesan teks terkirim ke $phone!";
?>
