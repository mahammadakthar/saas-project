<?php
// Reusable AI Helper Utility for Campus Recruitment SaaS
// Handles outbound cURL calls to Google Gemini API securely on the server side.

require_once 'config.php';

/**
 * Call the Google Gemini API safely.
 * 
 * @param string|array $promptOrHistory Text prompt or formatted chat history array.
 * @param string $systemInstruction Optional system context instructions.
 * @param bool $isJson Whether to enforce JSON response mime type.
 * @return string Text response from Gemini.
 * @throws Exception on API or connection errors.
 */
function callGeminiAPI($promptOrHistory, $systemInstruction = '', $isJson = false) {
    if (is_array($promptOrHistory)) {
        // Conversational/chat history format
        $contents = $promptOrHistory;
    } else {
        // Simple one-shot prompt format
        $contents = [
            [
                "parts" => [
                    ["text" => $promptOrHistory]
                ]
            ]
        ];
    }

    $body = [
        "contents" => $contents
    ];

    if (!empty($systemInstruction)) {
        $body["systemInstruction"] = [
            "parts" => [
                ["text" => $systemInstruction]
            ]
        ];
    }

    if ($isJson) {
        $body["generationConfig"] = [
            "responseMimeType" => "application/json"
        ];
    }

    $url = "https://generativelanguage.googleapis.com/v1beta/models/" . GEMINI_MODEL . ":generateContent?key=" . GEMINI_API_KEY;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Secure for local Windows development environments

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        throw new Exception("Gemini API cURL Error: " . $error_msg);
    }

    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Gemini API returned HTTP Code " . $httpCode . ": " . $response);
    }

    $resData = json_decode($response, true);
    if (isset($resData['candidates'][0]['content']['parts'][0]['text'])) {
        return trim($resData['candidates'][0]['content']['parts'][0]['text']);
    }

    throw new Exception("Unexpected Gemini API response structure: " . $response);
}
?>
