<?php
$config = include("config.php");
$idInstance = $config["idInstance"];
$apiToken   = $config["apiToken"];

$phone = $_POST['phone'];
$filePath = $_FILES['file']['tmp_name'];
$fileName = $_FILES['file']['name'];

// Upload file ke Green API
$urlUpload = "https://api.green-api.com/waInstance{$idInstance}/UploadFile/{$apiToken}";
$fileData = base64_encode(file_get_contents($filePath));

$dataUpload = [
    "file" => $fileData,
    "fileName" => $fileName
];

$options = [
    "http" => [
        "header"  => "Content-Type: application/json\r\n",
        "method"  => "POST",
        "content" => json_encode($dataUpload),
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($urlUpload, false, $context);
$responseData = json_decode($response, true);

// Kirim file yang sudah diupload
$urlSendFile = "https://api.green-api.com/waInstance{$idInstance}/SendFileByUpload/{$apiToken}";
$dataSend = [
    "chatId" => $phone . "@c.us",
    "body" => $responseData['fileData'],
    "fileName" => $fileName,
    "caption" => "File dari Green-API"
];

$optionsSend = [
    "http" => [
        "header"  => "Content-Type: application/json\r\n",
        "method"  => "POST",
        "content" => json_encode($dataSend),
    ]
];

$contextSend = stream_context_create($optionsSend);
$resultSend = file_get_contents($urlSendFile, false, $contextSend);

file_put_contents("logs.txt", date('Y-m-d H:i:s')." FILE to $phone: $fileName\n", FILE_APPEND);

echo "File terkirim ke $phone!";
?>
