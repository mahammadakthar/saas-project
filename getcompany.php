<?php
session_start();
if (!isset($_SESSION['email'])) {
    exit("Unauthorized");
}
require_once 'config.php';
$conn = getDBConnection();
$email = $conn->real_escape_string($_GET['email']);

$sql = "SELECT * FROM companys WHERE email = '" . $email . "'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<div style='text-align: center; margin-bottom: 20px;'>";
echo "  <div style='width: 80px; height: 80px; border-radius: 50%; background: #E0F2F1; color: #0D9488; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; border: 3px solid #E2E8F0; margin-bottom: 8px;'>";
echo "    <i class='fa-regular fa-building'></i>";
echo "  </div>";
echo "  <h4 style='margin: 0; font-weight: 700; color: #0F172A;'>" . $row['name'] . "</h4>";
echo "  <span style='font-size: 12px; color: #64748B;'>" . $row['email'] . "</span>";
echo "</div>";

echo "<div class='table-responsive' style='box-shadow: none !important; border: 1px solid #E2E8F0 !important;'>";
echo "  <table class='table' style='margin-bottom:0 !important;'>";
echo "    <tbody>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Location</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['location'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Phone</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['phone'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>C.E.O</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['ceo'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>C.T.O</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['cto'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>H.R. Manager</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['hr'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Net Worth</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['worth'] . " Crores</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Founded Year</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['founded'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 8px 12px !important;'>Founder</th><td style='padding: 8px 12px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row['founder'] . "</td></tr>";
echo "    </tbody>";
echo "  </table>";
echo "</div>";

$conn->close();
?>