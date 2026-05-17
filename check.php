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

$sql1   = "SELECT * FROM students WHERE email = '$s_mail'";
$result1 = $conn->query($sql1);
$row1   = $result1->fetch_assoc();

$sql2   = "SELECT * FROM vacancy WHERE job_id = $job_id";
$result2 = $conn->query($sql2);
$row2   = $result2->fetch_assoc();

if (!$row1 || !$row2) {
    echo "<div style='color:#DC2626; font-size:13px; padding:10px;'>⚠ Could not load eligibility data. Please try again.</div>";
    $conn->close();
    exit();
}

$tick = "<span style='color:#16A34A; font-size:13px; margin-left:6px;'>✔</span>";
$cross = "<span style='color:#DC2626; font-size:13px; margin-left:6px;'>✘</span>";

$degreeOk = ($row1['degree'] == $row2['degree_e']);
$cpiOk    = ($row1['cpi']    >= $row2['cpi_e']);
$yearOk   = ($row1['year']   >= $row2['year_e']);
$twpOk    = ($row1['12p']    >= $row2['12p_e']);
$tenpOk   = ($row1['10p']    >= $row2['10p_e']);
$eligible = $degreeOk && $cpiOk && $yearOk && $twpOk && $tenpOk;

echo "<div style='font-size:12px; line-height:2;'>";
echo "<strong style='font-size:13px; color:#0F172A;'>Eligibility Checklist</strong><br>";
echo "Degree required: <strong>{$row2['degree_e']}</strong>" . ($degreeOk ? $tick : $cross) . "<br>";
echo "CPI ≥ <strong>{$row2['cpi_e']}</strong>" . ($cpiOk ? $tick : $cross) . "<br>";
echo "Grad Year ≥ <strong>{$row2['year_e']}</strong>" . ($yearOk ? $tick : $cross) . "<br>";
echo "12th % ≥ <strong>{$row2['12p_e']}</strong>" . ($twpOk ? $tick : $cross) . "<br>";
echo "10th % ≥ <strong>{$row2['10p_e']}</strong>" . ($tenpOk ? $tick : $cross) . "<br>";
echo "</div>";

if ($eligible) {
    echo "<div style='margin-top:10px; padding:8px 12px; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:6px; font-size:12px; color:#166534;'>";
    echo "<strong>✅ You are eligible!</strong><br>";
    echo "<button type='button' style='margin-top:8px; padding:6px 16px; font-size:12px; background:#16A34A; color:white; border:none; border-radius:6px; cursor:pointer;'";
    echo " onclick=\"apply_fun('" . intval($row2['job_id']) . "','" . htmlspecialchars($s_mail) . "','" . htmlspecialchars($row2['company_name']) . "',this)\">";
    echo "Apply Now</button></div>";
} else {
    echo "<div style='margin-top:10px; padding:8px 12px; background:#FFF5F5; border:1px solid #FED7D7; border-radius:6px; font-size:12px; color:#DC2626;'>";
    echo "<strong>❌ You are not eligible for this position.</strong></div>";
}

$conn->close();
?>