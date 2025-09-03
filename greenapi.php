<?php
include "config.php";

class GreenAPI {
    private $idInstance;
    private $apiToken;

    public function __construct() {
        $this->idInstance = GREEN_API_ID;
        $this->apiToken = GREEN_API_TOKEN;
    }

    private function request($endpoint, $data = null) {
        $url = "https://api.green-api.com/waInstance{$this->idInstance}/{$endpoint}/{$this->apiToken}";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }
        curl_close($ch);
        return json_decode($response, true);
    }

    public function getStatus() {
        return $this->request("getStateInstance");
    }

    public function sendMessage($phone, $message) {
        return $this->request("sendMessage", [
            "chatId" => $phone . "@c.us",
            "message" => $message
        ]);
    }

    public function sendFile($phone, $filename, $caption = "") {
        $fileData = base64_encode(file_get_contents($filename));
        return $this->request("sendFileByUpload", [
            "chatId" => $phone . "@c.us",
            "file" => $fileData,
            "fileName" => basename($filename),
            "caption" => $caption
        ]);
    }
}
