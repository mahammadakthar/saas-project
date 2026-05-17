<?php
session_start();
if (!isset($_SESSION['email'])) {
    exit("Unauthorized");
}
require_once 'config.php';
$conn = getDBConnection();
$job_id = intval($_GET['job_id']);

$sql = "SELECT * FROM vacancy WHERE job_id = " . $job_id;
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h4 style='font-size:14px; font-weight:700; color:#475569; margin: 15px 0 10px 0;'><i class='fa-solid fa-briefcase' style='color:#0D9488; margin-right:4px;'></i> Job Opening Details</h4>";
echo "<div class='table-responsive' style='box-shadow: none !important; border: 1px solid #E2E8F0 !important;'>";
echo "  <table class='table' style='margin-bottom:0 !important;'>";
echo "    <tbody>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Job ID</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['job_id'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Job Title</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['job_title'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Compensation</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['salary'] . " LPA</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Location</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['location'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Deadline Date</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['deadline'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Service Bond</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['bond'] . " Years</td></tr>";
echo "    </tbody>";
echo "  </table>";
echo "</div>";

$conn->close();
?>