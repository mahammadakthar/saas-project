<?php
// ============================================================
// SmartHire AI - Configuration File Template
// ============================================================
// INSTRUCTIONS:
// 1. Copy this file: cp config.example.php config.php
// 2. Fill in your real values below
// 3. Never commit config.php to Git (it's in .gitignore)
// ============================================================

ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);

// --- Database Settings ---
define('DB_SERVER',   'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'your_mysql_password');
define('DB_NAME',     'project');

// --- Gemini AI API Settings ---
// Get your free API key at: https://aistudio.google.com/app/apikey
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
define('GEMINI_MODEL',   'gemini-2.5-flash');

/**
 * Gets a secure database connection.
 * @return mysqli
 */
function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(["error" => "Database Connection Failed: " . $conn->connect_error]));
    }
    return $conn;
}
?>
