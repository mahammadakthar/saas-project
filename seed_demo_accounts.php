<?php
// seed_demo_accounts.php — Creates three demo login accounts
// Run this once via: http://localhost:8000/seed_demo_accounts.php
// Then DELETE this file for security.

require_once 'config.php';
$conn = getDBConnection();

$errors = [];
$success = [];

// ── 1. DEMO STUDENT ──────────────────────────────────────────────────────────
// Email: student@demo.com | Password: demo1234
$sEmail = 'student@demo.com';
$check = $conn->query("SELECT email FROM students WHERE email = '$sEmail'");
if ($check->num_rows === 0) {
    $sql = "INSERT INTO students (name, email, dob, branch, year, cpi, `12p`, `10p`, pwd, phone, degree, resume)
            VALUES ('Demo Student', 'student@demo.com', '2002-06-15', 'CSE', 2026, 8.50, 88.00, 90.00, 'demo1234', '9999000001', 'B.Tech', ' ')";
    if ($conn->query($sql)) {
        // Also seed an AI evaluation row
        $conn->query("INSERT IGNORE INTO ai_evaluations (email, resume_score, resume_verdict, resume_summary, aptitude_score, technical_score, feedback_json)
                      VALUES ('student@demo.com', 85, 'Shortlist', 'Well-rounded student with solid programming fundamentals.', 80, 82,
                      '{\"skills\":[\"Java\",\"SQL\",\"HTML\"],\"positives\":[\"Good academics\"],\"negatives\":[\"Needs more projects\"]}')");
        $success[] = "✅ Demo Student created: <b>student@demo.com</b> / <b>demo1234</b>";
    } else {
        $errors[] = "❌ Failed to create student: " . $conn->error;
    }
} else {
    $success[] = "ℹ️ Demo Student already exists: <b>student@demo.com</b> / <b>demo1234</b>";
}

// ── 2. DEMO COMPANY ──────────────────────────────────────────────────────────
// Email: company@demo.com | Password: demo1234
$cEmail = 'company@demo.com';
$checkC = $conn->query("SELECT email FROM companys WHERE email = '$cEmail'");
if ($checkC->num_rows === 0) {
    $sql = "INSERT INTO companys (name, email, pwd, phone, location, ceo, cto, hr, worth, founded, founder, resume)
            VALUES ('Demo Corp', 'company@demo.com', 'demo1234', '9999000002', 'Mumbai', 'Alice CEO', 'Bob CTO', 'Carol HR', '5000', '2020', 'Eve Founder', ' ')";
    if ($conn->query($sql)) {
        // Also insert a demo vacancy for this company
        $conn->query("INSERT IGNORE INTO vacancy (company_name, job_title, salary, location, deadline, bond, age_e, degree_e, cpi_e, year_e, `12p_e`, `10p_e`)
                      VALUES ('Demo Corp', 'Full Stack Developer', 18.00, 'Mumbai', '2026-12-31', 0, 30, 'B.Tech', 7.50, 2026, 75.00, 75.00)");
        $success[] = "✅ Demo Company created: <b>company@demo.com</b> / <b>demo1234</b> (+ vacancy posted)";
    } else {
        $errors[] = "❌ Failed to create company: " . $conn->error;
    }
} else {
    $success[] = "ℹ️ Demo Company already exists: <b>company@demo.com</b> / <b>demo1234</b>";
}

// ── 3. ADMIN ACCOUNT (hardcoded, no DB entry needed) ─────────────────────────
$success[] = "ℹ️ Admin login is hardcoded: <b>admin@smarthire.ai</b> / <b>admin123</b> (no DB record required)";

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo Accounts Seeder</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        body { background: #F8FAFC; padding: 50px; font-family: sans-serif; }
        .card { background: white; border-radius: 12px; padding: 30px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h2 { color: #4F46E5; margin-bottom: 20px; }
        .item { padding: 10px 14px; margin-bottom: 10px; border-radius: 8px; font-size: 14px; }
        .item.ok { background: #F0FDF4; border: 1px solid #BBF7D0; color: #166534; }
        .item.err { background: #FFF5F5; border: 1px solid #FED7D7; color: #DC2626; }
        .login-box { background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 10px; padding: 16px 20px; margin-top: 20px; }
        .login-box h4 { color: #3730A3; margin: 0 0 10px 0; }
        .login-box table { width: 100%; font-size: 13px; }
        .login-box td { padding: 4px 8px; }
        .badge-type { background: #4F46E5; color: white; font-size: 10px; padding: 2px 6px; border-radius: 4px; }
        .btn-back { margin-top: 20px; }
    </style>
</head>
<body>
<div class="card">
    <h2>🚀 SmartHire AI — Demo Account Setup</h2>
    <?php foreach ($success as $msg): ?>
        <div class="item ok"><?= $msg ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $msg): ?>
        <div class="item err"><?= $msg ?></div>
    <?php endforeach; ?>

    <div class="login-box">
        <h4>📋 Demo Login Credentials</h4>
        <table>
            <tr>
                <td><span class="badge-type">STUDENT</span></td>
                <td><b>student@demo.com</b></td>
                <td>password: <code>demo1234</code></td>
            </tr>
            <tr>
                <td><span class="badge-type">COMPANY</span></td>
                <td><b>company@demo.com</b></td>
                <td>password: <code>demo1234</code></td>
            </tr>
            <tr>
                <td><span class="badge-type">ADMIN</span></td>
                <td><b>admin@smarthire.ai</b></td>
                <td>password: <code>admin123</code></td>
            </tr>
        </table>
    </div>

    <a href="index.html" class="btn btn-primary btn-back">Go to Login Page →</a>
</div>
</body>
</html>
