<?php
// apply_with_resume.php — Handles job application with resume file upload
// Called via multipart/form-data POST from student_dash.php apply modal

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not logged in. Please login again.']);
    exit();
}

require_once 'config.php';
$conn = getDBConnection();

$s_mail  = $_SESSION['email'];
$job_id  = isset($_POST['job_id'])  ? intval($_POST['job_id'])  : 0;
$c_name  = isset($_POST['c_name'])  ? trim($_POST['c_name'])    : '';

if (!$job_id || !$c_name) {
    echo json_encode(['success' => false, 'error' => 'Missing job or company information.']);
    exit();
}

// ── 1. Get company email from name ─────────────────────────────
$stmt = $conn->prepare("SELECT email FROM companys WHERE name = ?");
$stmt->bind_param("s", $c_name);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$res) {
    echo json_encode(['success' => false, 'error' => "Company '{$c_name}' not found in system."]);
    exit();
}
$c_mail = $res['email'];

// ── 2. Check duplicate application ────────────────────────────
$stmt2 = $conn->prepare("SELECT app_id, status FROM applications WHERE job_id = ? AND s_mail = ?");
$stmt2->bind_param("is", $job_id, $s_mail);
$stmt2->execute();
$existing = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

if ($existing) {
    $statusLabel = $existing['status'] == 1 ? 'Accepted' : ($existing['status'] == -1 ? 'Rejected' : 'Pending');
    echo json_encode([
        'success'    => false,
        'duplicate'  => true,
        'error'      => "You have already applied for this position. Current status: {$statusLabel}."
    ]);
    exit();
}

// ── 3. Handle resume file upload ───────────────────────────────
$resume_path = null;

if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    $file     = $_FILES['resume'];
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed  = ['pdf', 'doc', 'docx', 'txt'];

    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'error' => 'Invalid file type. Only PDF, DOC, DOCX, TXT allowed.']);
        exit();
    }

    if ($file['size'] > 5 * 1024 * 1024) { // 5MB
        echo json_encode(['success' => false, 'error' => 'File too large. Maximum size is 5MB.']);
        exit();
    }

    $uploadDir = __DIR__ . '/uploads/resumes/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Unique filename: studentemail_jobid_timestamp.ext
    $safeEmail   = preg_replace('/[^a-z0-9]/', '_', strtolower($s_mail));
    $fileName    = $safeEmail . '_job' . $job_id . '_' . time() . '.' . $ext;
    $destination = $uploadDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        echo json_encode(['success' => false, 'error' => 'Failed to save resume file. Please try again.']);
        exit();
    }

    $resume_path = 'uploads/resumes/' . $fileName;

    // Also update the student's resume path in their profile
    $stmt3 = $conn->prepare("UPDATE students SET resume = ? WHERE email = ?");
    $stmt3->bind_param("ss", $resume_path, $s_mail);
    $stmt3->execute();
    $stmt3->close();
} else if (isset($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
    echo json_encode(['success' => false, 'error' => 'Resume upload failed. Please try again.']);
    exit();
}

// ── 4. Insert application record ───────────────────────────────
$stmt4 = $conn->prepare("INSERT INTO applications (job_id, s_mail, c_mail, status, resume_path) VALUES (?, ?, ?, 0, ?)");
$stmt4->bind_param("isss", $job_id, $s_mail, $c_mail, $resume_path);

if ($stmt4->execute()) {
    $stmt4->close();
    $conn->close();
    echo json_encode([
        'success'     => true,
        'message'     => 'Application submitted successfully! The recruiter will review your profile.',
        'has_resume'  => ($resume_path !== null),
        'company'     => $c_name
    ]);
} else {
    $err = $stmt4->error;
    $stmt4->close();
    $conn->close();
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $err]);
}
?>
