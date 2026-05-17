<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "password";
$dbname     = "project";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error");
}

$job_id = intval($_GET['job_id']);
$s_mail = $conn->real_escape_string($_GET['s_mail']);
$c_name = $conn->real_escape_string($_GET['c_name']);

// Resolve company email from name
$sql1   = "SELECT email FROM companys WHERE name = '$c_name'";
$result1 = $conn->query($sql1);
$row1   = $result1 ? $result1->fetch_assoc() : null;
$c_mail = $row1 ? $row1['email'] : '';

// Check if already applied
$sql3   = "SELECT * FROM applications WHERE job_id = $job_id AND s_mail = '$s_mail'";
$result3 = $conn->query($sql3);

if ($result3 && $result3->num_rows != 0) {
    $row = $result3->fetch_assoc();
    if ($row['status'] == 0) {
        echo "<div style='padding:8px 12px; background:#FFF7ED; border:1px solid #FED7AA; border-radius:6px; font-size:12px; color:#92400E;'>";
        echo "<strong>⏳ Application Pending</strong> — awaiting recruiter review.";
        echo "</div>";
    } elseif ($row['status'] == 1) {
        echo "<div style='padding:8px 12px; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:6px; font-size:12px; color:#166534;'>";
        echo "<strong>🎉 Application Accepted!</strong> Congratulations!";
        echo "</div>";
    } else {
        echo "<div style='padding:8px 12px; background:#FFF5F5; border:1px solid #FED7D7; border-radius:6px; font-size:12px; color:#DC2626;'>";
        echo "<strong>❌ Application Rejected.</strong>";
        echo "</div>";
    }
} else {
    // Submit new application
    if ($c_mail === '') {
        echo "<div style='padding:8px 12px; background:#FFF5F5; border:1px solid #FED7D7; border-radius:6px; font-size:12px; color:#DC2626;'>";
        echo "<strong>Error:</strong> Company not found.";
        echo "</div>";
    } else {
        $sql2   = "INSERT INTO applications (job_id, s_mail, c_mail, status) VALUES ($job_id, '$s_mail', '$c_mail', 0)";
        $result2 = $conn->query($sql2);
        if ($result2) {
            echo "<div style='padding:8px 12px; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:6px; font-size:12px; color:#166534;'>";
            echo "<strong>✅ Applied successfully!</strong> Your application is now under review.";
            echo "</div>";
        } else {
            echo "<div style='padding:8px 12px; background:#FFF5F5; border:1px solid #FED7D7; border-radius:6px; font-size:12px; color:#DC2626;'>";
            echo "<strong>Error applying:</strong> " . htmlspecialchars($conn->error);
            echo "</div>";
        }
    }
}

$conn->close();
?>