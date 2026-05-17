<?php
session_start();
if (!isset($_SESSION['email'])) {
    exit("Unauthorized");
}
require_once 'config.php';
$conn = getDBConnection();
$name = $conn->real_escape_string($_GET['name']);

$sql = "SELECT * FROM vacancy WHERE company_name = '" . $name . "'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div style='text-align:center; padding:20px; color:#94A3B8; font-size:13px;'>No active vacancies listed by this company.</div>";
} else {
    echo "<div class='table-responsive' style='box-shadow: none !important; border: 1px solid #E2E8F0 !important;'>";
    echo "  <table class='table' style='margin-bottom:0 !important;'>";
    echo "    <thead>";
    echo "      <tr>";
    echo "        <th style='font-size:11px;'>Job Title</th>";
    echo "        <th style='font-size:11px;'>Salary</th>";
    echo "        <th style='font-size:11px;'>Location</th>";
    echo "        <th style='font-size:11px; text-align:center;'>Eligibility Action</th>";
    echo "      </tr>";
    echo "    </thead>";
    echo "    <tbody>";
    
    while ($row = $result->fetch_assoc()) {
        echo "      <tr>";
        echo "        <td style='font-weight:600; color:#0F172A;'>" . $row['job_title'] . "</td>";
        echo "        <td>" . $row['salary'] . " LPA</td>";
        echo "        <td>" . $row['location'] . "</td>";
        
        $sql1 = "SELECT * FROM applications WHERE s_mail = '" . $_SESSION['email'] . "' AND job_id=" . $row['job_id'];
        $result1 = $conn->query($sql1);
        
        if ($result1 && $result1->num_rows != 0) {
            $row1 = $result1->fetch_assoc();
            if ($row1['status'] == 0) {
                echo "        <td style='text-align:center;'><span class='badge-pending'>Pending</span></td>";
            } elseif ($row1['status'] == 1) {
                echo "        <td style='text-align:center;'><span class='badge-accepted'>Accepted</span></td>";
            } else {
                echo "        <td style='text-align:center;'><span class='badge-rejected'>Rejected</span></td>";
            }
        } else {
            echo "        <td style='text-align:center;'>";
            echo "          <button type='button' style='padding: 6px 12px !important; font-size: 11px !important; background: #0D9488 !important; border-radius: 6px !important;' onclick=\"msg('" . $row['job_id'] . "','" . $_SESSION['email'] . "', this)\">";
            echo "            <i class='fa-solid fa-list-check'></i> Check Eligibility";
            echo "          </button>";
            echo "        </td>";
        }
        echo "      </tr>";
    }
    
    echo "    </tbody>";
    echo "  </table>";
    echo "</div>";
}
$conn->close();
?>