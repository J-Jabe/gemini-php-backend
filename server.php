<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=utf-8");

// ===== ВСТАВЬ НОВЫЙ, РАБОЧИЙ GEMINI API KEY =====
$api_key = "AIzaSyCPNKYru0ypyl9eD-u2KASn386GucATfbU";

$input = json_decode(file_get_contents("php://input"), true);
$userMessage = trim($input["message"] ?? "");

if ($userMessage === "") {
    echo json_encode(["error" => "EMPTY_MESSAGE"]);
    exit;
}

$url = "https://generativelanguage.googleapis.com/v1beta/models/"
     . "gemini-1.5-flash:generateContent?key=" . $api_key;

$data = [
    "contents" => [
        [
            "parts" => [["text" => $userMessage]]
        ]
    ]
];

$options = [
    "http" => [
        "method"  => "POST",
        "header"  => "Content-Type: application/json\r\n",
        "content" => json_encode($data),
        "timeout" => 20
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

if ($result === false) {
    echo json_encode(["error" => "REQUEST_FAILED", "details" => error_get_last()]);
    exit;
}

echo $result;