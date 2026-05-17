<?php
// Secure Server-side API Proxy for Google Gemini
// Campus Recruitment and Assessment SaaS

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config.php';

// Enforce student/company session safety
session_start();
if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access. Please login first."]);
    exit();
}

// Read raw body
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON payload."]);
    exit();
}

$contents = isset($input['contents']) ? $input['contents'] : null;
$systemInstructionText = isset($input['systemInstruction']) ? $input['systemInstruction'] : '';
$isJson = isset($input['isJson']) ? (bool)$input['isJson'] : false;

if (!$contents) {
    http_response_code(400);
    echo json_encode(["error" => "Missing 'contents' field."]);
    exit();
}

// Format the Gemini call body
$body = [
    "contents" => $contents
];

if (!empty($systemInstructionText)) {
    $body["systemInstruction"] = [
        "parts" => [
            ["text" => $systemInstructionText]
        ]
    ];
}

if ($isJson) {
    $body["generationConfig"] = [
        "responseMimeType" => "application/json"
    ];
}

// Call Google Gemini via CURL — with timeout
$url = "https://generativelanguage.googleapis.com/v1beta/models/" . GEMINI_MODEL . ":generateContent?key=" . GEMINI_API_KEY;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);
    // Return a valid 200 with error flag so JS doesn't crash
    http_response_code(200);
    echo json_encode([
        "error" => "Connection error: " . $error_msg,
        "quota_exceeded" => false
    ]);
    exit();
}

curl_close($ch);

// Handle quota / rate limit — return 200 with error flag so JS can show fallback
if ($httpCode === 429 || $httpCode === 503) {
    http_response_code(200);
    echo json_encode([
        "error" => "AI service temporarily unavailable (quota/rate limit). Offline mode active.",
        "quota_exceeded" => true,
        "http_code" => $httpCode
    ]);
    exit();
}

// For all other non-200 responses, return graceful error
if ($httpCode !== 200) {
    http_response_code(200);
    echo json_encode([
        "error" => "AI API returned error code " . $httpCode,
        "quota_exceeded" => false,
        "raw" => substr($response, 0, 200)
    ]);
    exit();
}

// Success — return Gemini response
echo $response;
?>
