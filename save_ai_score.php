<?php
// Secure Score Persistence Database Endpoint
// Campus Recruitment and Assessment SaaS

header('Content-Type: application/json');

require_once 'config.php';

session_start();
if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized. Please login first."]);
    exit();
}

$email = $_SESSION['email'];

// Read POST data
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON payload."]);
    exit();
}

$conn = getDBConnection();

// Check if record already exists for this candidate
$checkQuery = "SELECT email FROM ai_evaluations WHERE email = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$exists = ($result->num_rows > 0);
$stmt->close();

if ($exists) {
    // Dynamically build the update query based on provided fields
    $updates = [];
    $types = "";
    $params = [];

    if (isset($input['resume_score'])) {
        $updates[] = "resume_score = ?";
        $types .= "i";
        $params[] = intval($input['resume_score']);
    }
    if (isset($input['resume_verdict'])) {
        $updates[] = "resume_verdict = ?";
        $types .= "s";
        $params[] = $input['resume_verdict'];
    }
    if (isset($input['resume_summary'])) {
        $updates[] = "resume_summary = ?";
        $types .= "s";
        $params[] = $input['resume_summary'];
    }
    if (isset($input['aptitude_score'])) {
        $updates[] = "aptitude_score = ?";
        $types .= "i";
        $params[] = intval($input['aptitude_score']);
    }
    if (isset($input['technical_score'])) {
        $updates[] = "technical_score = ?";
        $types .= "i";
        $params[] = intval($input['technical_score']);
    }
    if (isset($input['feedback_json'])) {
        $updates[] = "feedback_json = ?";
        $types .= "s";
        $params[] = $input['feedback_json'];
    }

    if (count($updates) > 0) {
        $updateQuery = "UPDATE ai_evaluations SET " . implode(", ", $updates) . " WHERE email = ?";
        $types .= "s";
        $params[] = $email;

        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param($types, ...$params);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "AI scores successfully updated."]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to update AI scores: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => true, "message" => "No new score fields provided for update."]);
    }
} else {
    // Insert new record
    $resume_score = isset($input['resume_score']) ? intval($input['resume_score']) : null;
    $resume_verdict = isset($input['resume_verdict']) ? $input['resume_verdict'] : null;
    $resume_summary = isset($input['resume_summary']) ? $input['resume_summary'] : null;
    $aptitude_score = isset($input['aptitude_score']) ? intval($input['aptitude_score']) : null;
    $technical_score = isset($input['technical_score']) ? intval($input['technical_score']) : null;
    $feedback_json = isset($input['feedback_json']) ? $input['feedback_json'] : null;

    $insertQuery = "INSERT INTO ai_evaluations (email, resume_score, resume_verdict, resume_summary, aptitude_score, technical_score, feedback_json) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("sissiis", $email, $resume_score, $resume_verdict, $resume_summary, $aptitude_score, $technical_score, $feedback_json);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "AI scores successfully recorded."]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to record AI scores: " . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
