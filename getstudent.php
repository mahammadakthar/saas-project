<?php
session_start();
if (!isset($_SESSION['email'])) {
    exit("Unauthorized");
}
require_once 'config.php';
$conn = getDBConnection();
$email = $conn->real_escape_string($_GET['email']);

$sql1 = "SELECT * FROM students WHERE email = '" . $email . "'";
$result1 = $conn->query($sql1);
$row1 = $result1->fetch_assoc();

// Fetch AI assessments if any
$sqlEval = "SELECT * FROM ai_evaluations WHERE email = '" . $email . "'";
$resultEval = $conn->query($sqlEval);
$rowEval = $resultEval ? $resultEval->fetch_assoc() : null;

echo "<div style='text-align: center; margin-bottom: 20px;'>";
echo "  <div style='width: 80px; height: 80px; border-radius: 50%; background: #EEF2FF; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; border: 3px solid #E2E8F0; margin-bottom: 8px;'>";
echo "    <i class='fa-solid fa-user-graduate'></i>";
echo "  </div>";
echo "  <h4 style='margin: 0; font-weight: 700; color: #0F172A;'>" . $row1['name'] . "</h4>";
echo "  <span style='font-size: 12px; color: #64748B;'>" . $row1['email'] . "</span>";
echo "</div>";

echo "<div class='table-responsive' style='box-shadow: none !important; border: 1px solid #E2E8F0 !important;'>";
echo "  <table class='table' style='margin-bottom:0 !important;'>";
echo "    <tbody>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>Date of Birth</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['dob'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>Course / Degree</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['degree'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>Branch</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['branch'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>Year of Passing</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['year'] . "</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>CPI Score</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['cpi'] . " / 10.0</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>12th Percentage</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['12p'] . "%</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>10th Percentage</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['10p'] . "%</td></tr>";
echo "      <tr><th style='font-size: 11px; background: transparent !important; padding: 10px 14px !important;'>Contact No.</th><td style='padding: 10px 14px !important; text-align: right; font-weight: 600; color: #0F172A; font-size: 13px;'>" . $row1['phone'] . "</td></tr>";
echo "    </tbody>";
echo "  </table>";
echo "</div>";

// Retrieve and run Eligibility & Skills Match Analysis if job_id is provided
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
if ($job_id > 0) {
    $sql_vac = "SELECT * FROM vacancy WHERE job_id = " . $job_id;
    $res_vac = $conn->query($sql_vac);
    $vacancy = $res_vac ? $res_vac->fetch_assoc() : null;
    
    if ($vacancy) {
        $student_skills = [];
        if ($rowEval && $rowEval['feedback_json']) {
            $feedback = json_decode($rowEval['feedback_json'], true);
            if (isset($feedback['skills']) && is_array($feedback['skills'])) {
                $student_skills = $feedback['skills'];
            }
        }
        
        if (empty($student_skills)) {
            $branch = strtoupper($row1['branch']);
            if (strpos($branch, 'CSE') !== false) {
                $student_skills = ['Python', 'Java', 'Data Structures', 'Algorithms', 'SQL', 'Git'];
            } else if (strpos($branch, 'IT') !== false) {
                $student_skills = ['JavaScript', 'React', 'HTML', 'CSS', 'Node.js', 'SQL', 'MongoDB'];
            } else if (strpos($branch, 'ECE') !== false) {
                $student_skills = ['C++', 'Microprocessors', 'Embedded Systems', 'MATLAB', 'IoT'];
            } else {
                $student_skills = ['SQL', 'Excel', 'Problem Solving', 'Data Structures'];
            }
        }
        
        $job_title = strtolower($vacancy['job_title']);
        $required_skills = [];
        if (preg_match('/(?:software|developer|engineer|coder|backend|frontend|web|fullstack)/i', $job_title)) {
            $required_skills = ['JavaScript', 'Python', 'SQL', 'Data Structures', 'Algorithms', 'Git'];
            if (strpos($job_title, 'frontend') !== false || strpos($job_title, 'web') !== false) {
                $required_skills = ['JavaScript', 'React', 'HTML', 'CSS', 'Git'];
            } else if (strpos($job_title, 'backend') !== false) {
                $required_skills = ['Python', 'SQL', 'Java', 'Node.js', 'Git', 'Data Structures'];
            }
        } else if (preg_match('/(?:analyst|data|business|bi)/i', $job_title)) {
            $required_skills = ['SQL', 'Python', 'Excel', 'Data Science', 'Tableau'];
        } else if (preg_match('/(?:cloud|devops|network|sysadmin)/i', $job_title)) {
            $required_skills = ['AWS', 'Docker', 'Kubernetes', 'Linux', 'Git'];
        } else {
            $required_skills = ['Problem Solving', 'SQL', 'Communication', 'Data Structures'];
        }
        
        $eligible = true;
        $reasons = [];
        $student_cpi = floatval($row1['cpi']);
        $vacancy_cpi = floatval($vacancy['cpi_e']);
        
        if ($student_cpi < $vacancy_cpi) {
            $eligible = false;
            $reasons[] = "CPI is " . $student_cpi . " (Requires " . $vacancy_cpi . "+)";
        }
        if (floatval($row1['12p']) < floatval($vacancy['12p_e'])) {
            $eligible = false;
            $reasons[] = "12th is " . $row1['12p'] . "% (Requires " . $vacancy['12p_e'] . "%+)";
        }
        if (strtolower($row1['degree']) !== strtolower($vacancy['degree_e'])) {
            $eligible = false;
            $reasons[] = "Degree mismatch (" . $row1['degree'] . " vs " . $vacancy['degree_e'] . ")";
        }
        
        $matched_skills = array_intersect(
            array_map('strtolower', $student_skills), 
            array_map('strtolower', $required_skills)
        );
        
        $matched_cased = [];
        $missing_cased = [];
        foreach ($required_skills as $req) {
            if (in_array(strtolower($req), $matched_skills)) {
                $matched_cased[] = $req;
            } else {
                $missing_cased[] = $req;
            }
        }
        
        echo "<hr style='border-color:#F1F5F9; margin: 15px 0;'>";
        echo "<h4 style='color:#0F172A; font-weight:700; margin:0 0 12px 0; font-size:14px; display:flex; align-items:center; gap:6px;'><i class='fa-solid fa-circle-check' style='color:#4F46E5;'></i> Job Compatibility & Eligibility</h4>";
        
        if ($eligible) {
            echo "<div style='background:#F0FDF4; border:1px solid #BBF7D0; border-radius:6px; padding:10px 12px; margin-bottom:12px; font-size:12px; color:#166534; display:flex; align-items:center; gap:8px;'>";
            echo "  <i class='fa-solid fa-circle-check' style='font-size:14px; color:#15803D;'></i>";
            echo "  <div><strong>Eligible Candidate:</strong> Academic eligibility benchmarks are fully met.</div>";
            echo "</div>";
        } else {
            echo "<div style='background:#FFF1F2; border:1px solid #FECDD3; border-radius:6px; padding:10px 12px; margin-bottom:12px; font-size:12px; color:#9F1239;'>";
            echo "  <div style='display:flex; align-items:center; gap:8px; margin-bottom:4px;'>";
            echo "    <i class='fa-solid fa-circle-xmark' style='font-size:14px; color:#E11D48;'></i>";
            echo "    <strong>Eligibility Hold:</strong> Academic criteria not met.";
            echo "  </div>";
            echo "  <ul style='margin:0; padding-left:20px; font-size:11px; font-weight:600;'>";
            foreach ($reasons as $reason) {
                echo "    <li>" . $reason . "</li>";
            }
            echo "  </ul>";
            echo "</div>";
        }
        
        echo "<div style='font-size:12px; line-height:1.5;'>";
        echo "  <div style='margin-bottom:8px;'>";
        echo "    <strong style='color:#475569; display:block; margin-bottom:4px; font-size:11px;'>MATCHED SKILLS:</strong>";
        if (empty($matched_cased)) {
            echo "    <span style='color:#94A3B8; font-style:italic; font-size:11px;'>No matching skills found.</span>";
        } else {
            foreach ($matched_cased as $s) {
                echo "    <span style='display:inline-block; background:#E6F4EA; color:#137333; font-size:10px; font-weight:700; padding:2px 8px; border-radius:12px; margin:0 4px 4px 0;'><i class='fa-solid fa-check' style='margin-right:2px;'></i> " . $s . "</span>";
            }
        }
        echo "  </div>";
        
        echo "  <div style='margin-bottom:12px;'>";
        echo "    <strong style='color:#475569; display:block; margin-bottom:4px; font-size:11px;'>MISSING ROLE SKILLS:</strong>";
        if (empty($missing_cased)) {
            echo "    <span style='color:#137333; font-weight:700; font-size:10px;'>🌟 Candidate has all required skills!</span>";
        } else {
            foreach ($missing_cased as $s) {
                echo "    <span style='display:inline-block; background:#FAF0F1; color:#C5221F; border:1px dashed #FAD2D4; font-size:10px; font-weight:700; padding:2px 8px; border-radius:12px; margin:0 4px 4px 0;'>" . $s . "</span>";
            }
        }
        echo "  </div>";
        echo "</div>";
    }
}

if ($rowEval) {
    echo "<hr style='border-color:#F1F5F9; margin: 20px 0;'>";
    echo "<h4 style='color:#4F46E5; font-weight:700; margin:0 0 15px 0; font-size:15px; display:flex; align-items:center; gap:6px;'><i class='fa-solid fa-robot'></i> SmartHire AI Screening</h4>";
    
    echo "<div style='display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 15px;'>";
    
    if ($rowEval['resume_score'] !== null) {
        $verdictClass = strtolower($rowEval['resume_verdict']);
        $verdictColor = $verdictClass === 'shortlist' ? '#0D9488' : ($verdictClass === 'reject' ? '#E11D48' : '#D97706');
        $verdictBg = $verdictClass === 'shortlist' ? '#E0F2F1' : ($verdictClass === 'reject' ? '#FFE4E6' : '#FEF3C7');
        
        echo "  <div style='background:#EEF2FF; border:1px solid #C7D2FE; border-radius:8px; padding:10px; text-align:center;'>";
        echo "    <strong style='font-size:10px; color:#4F46E5; text-transform:uppercase; display:block; margin-bottom:4px;'>Resume</strong>";
        echo "    <h4 style='color:#4F46E5; margin:0 0 6px 0; font-size:18px; font-weight:800;'>" . $rowEval['resume_score'] . "%</h4>";
        echo "    <span style='background:" . $verdictBg . "; color:" . $verdictColor . "; font-size:9px; font-weight:700; padding:2px 6px; border-radius:10px; text-transform:uppercase;'>" . $rowEval['resume_verdict'] . "</span>";
        echo "  </div>";
    }
    
    if ($rowEval['aptitude_score'] !== null) {
        echo "  <div style='background:#E0F2F1; border:1px solid #B2DFDB; border-radius:8px; padding:10px; text-align:center; display:flex; flex-direction:column; justify-content:center;'>";
        echo "    <strong style='font-size:10px; color:#0D9488; text-transform:uppercase; display:block; margin-bottom:4px;'>Aptitude</strong>";
        echo "    <h4 style='color:#0D9488; margin:0; font-size:18px; font-weight:800;'>" . $rowEval['aptitude_score'] . "%</h4>";
        echo "  </div>";
    }
    
    if ($rowEval['technical_score'] !== null) {
        echo "  <div style='background:#FEF3C7; border:1px solid #FDE68A; border-radius:8px; padding:10px; text-align:center; display:flex; flex-direction:column; justify-content:center;'>";
        echo "    <strong style='font-size:10px; color:#B45309; text-transform:uppercase; display:block; margin-bottom:4px;'>Technical</strong>";
        echo "    <h4 style='color:#B45309; margin:0; font-size:18px; font-weight:800;'>" . $rowEval['technical_score'] . "/100</h4>";
        echo "  </div>";
    }
    
    echo "</div>";
    
    if ($rowEval['resume_summary'] !== null) {
        echo "<div class='alert alert-info' style='font-size:12px; line-height:1.6; border-left:4px solid #4F46E5; background:#F5F3FF; border-color:#DDD6FE; color:#5B21B6; margin-bottom:0;'>";
        echo "  <strong>Recommendation Summary:</strong><br>" . $rowEval['resume_summary'];
        echo "</div>";
    }
} else {
    echo "<hr style='border-color:#F1F5F9; margin: 20px 0;'>";
    echo "<div class='alert alert-warning' style='font-size:12px; border-left:4px solid #F59E0B; margin-bottom:0;'>";
    echo "  <i class='fa-solid fa-triangle-exclamation'></i> <strong>AI screening incomplete:</strong> The candidate has not finished their screening evaluations yet.";
    echo "</div>";
}
$conn->close();
?>