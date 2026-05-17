<?php
// SmartHire AI - Server-side AI Matching & Ranking Engine
// Campus Recruitment and Assessment SaaS

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access. Please login first."]);
    exit();
}

require_once 'config.php';
$conn = getDBConnection();

$s_mail = isset($_GET['s_mail']) ? $conn->real_escape_string($_GET['s_mail']) : '';
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;

if (empty($s_mail) || $job_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Missing s_mail or job_id parameters."]);
    exit();
}

// 1. Fetch Student Details
$sql_student = "SELECT * FROM students WHERE email = '" . $s_mail . "'";
$res_student = $conn->query($sql_student);
if (!$res_student || $res_student->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Student not found."]);
    exit();
}
$student = $res_student->fetch_assoc();

// 2. Fetch Student Extracted Skills
$sql_eval = "SELECT feedback_json, resume_score FROM ai_evaluations WHERE email = '" . $s_mail . "'";
$res_eval = $conn->query($sql_eval);
$student_skills = [];

if ($res_eval && $res_eval->num_rows > 0) {
    $eval = $res_eval->fetch_assoc();
    $feedback = json_decode($eval['feedback_json'], true);
    if (isset($feedback['skills']) && is_array($feedback['skills'])) {
        $student_skills = $feedback['skills'];
    }
}

// Fallback student skills based on academic branch if no parsed resume is present
if (empty($student_skills)) {
    $branch = strtoupper($student['branch']);
    if (strpos($branch, 'CSE') !== false || strpos($branch, 'COMPUTER') !== false) {
        $student_skills = ['Python', 'Java', 'Data Structures', 'Algorithms', 'SQL', 'Git'];
    } else if (strpos($branch, 'IT') !== false || strpos($branch, 'INFORMATION') !== false) {
        $student_skills = ['JavaScript', 'React', 'HTML', 'CSS', 'Node.js', 'SQL', 'MongoDB'];
    } else if (strpos($branch, 'ECE') !== false || strpos($branch, 'ELECTRONICS') !== false) {
        $student_skills = ['C++', 'Microprocessors', 'Embedded Systems', 'MATLAB', 'IoT'];
    } else {
        $student_skills = ['SQL', 'Excel', 'Problem Solving', 'Data Structures'];
    }
}

// 3. Fetch Vacancy Details
$sql_vacancy = "SELECT * FROM vacancy WHERE job_id = " . $job_id;
$res_vacancy = $conn->query($sql_vacancy);
if (!$res_vacancy || $res_vacancy->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Vacancy job drive not found."]);
    exit();
}
$vacancy = $res_vacancy->fetch_assoc();

// 4. Determine Required Skills Dynamically from Job Title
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
    // Default general skills
    $required_skills = ['Problem Solving', 'SQL', 'Communication', 'Data Structures'];
}

// 5. Compute Weighted Match Score
$matched_skills = array_intersect(
    array_map('strtolower', $student_skills), 
    array_map('strtolower', $required_skills)
);
$missing_skills = array_diff(
    array_map('strtolower', $required_skills),
    array_map('strtolower', $student_skills)
);

// Map missing skills back to original casing for nice UX
$missing_skills_cased = [];
foreach ($required_skills as $req) {
    if (in_array(strtolower($req), $missing_skills)) {
        $missing_skills_cased[] = $req;
    }
}

// Skill Match Score (70% weight)
$skill_score = 0;
if (count($required_skills) > 0) {
    $skill_score = (count($matched_skills) / count($required_skills)) * 70;
}

// Academic Match Score (30% weight)
$academic_score = 0;

// CPI Contribution (15%)
$student_cpi = floatval($student['cpi']);
$vacancy_cpi = floatval($vacancy['cpi_e']);
if ($student_cpi >= $vacancy_cpi) {
    $academic_score += 10;
    // Extra marks for stellar CPI
    if ($student_cpi >= $vacancy_cpi + 0.5) {
        $academic_score += 5;
    }
}

// Degree/Course eligibility (10%)
if (strtolower($student['degree']) === strtolower($vacancy['degree_e'])) {
    $academic_score += 10;
}

// Percentage metrics contribution (5%)
$student_12 = floatval($student['12p']);
$vacancy_12 = floatval($vacancy['12p_e']);
$student_10 = floatval($student['10p']);
$vacancy_10 = floatval($vacancy['10p_e']);
if ($student_12 >= $vacancy_12 && $student_10 >= $vacancy_10) {
    $academic_score += 5;
}

// Total Raw Score
$total_match_score = min(round($skill_score + $academic_score), 100);

// Ensure a floor match score if they are academically eligible
if ($student_cpi >= $vacancy_cpi && $total_match_score < 40) {
    $total_match_score = 45;
}

// Academic strict eligibility check
$eligible = true;
$reasons = [];

if ($student_cpi < $vacancy_cpi) {
    $eligible = false;
    $reasons[] = "CPI/CGPA is below the minimum required " . $vacancy_cpi;
}
if ($student_12 < $vacancy_12) {
    $eligible = false;
    $reasons[] = "12th Percentage is below the minimum required " . $vacancy_12 . "%";
}
if (strtolower($student['degree']) !== strtolower($vacancy['degree_e'])) {
    $eligible = false;
    $reasons[] = "Degree " . $student['degree'] . " does not match required " . $vacancy['degree_e'];
}

// Output response
echo json_encode([
    "success" => true,
    "match_score" => $total_match_score,
    "matched_skills" => array_values(array_intersect($student_skills, $required_skills)),
    "missing_skills" => array_values($missing_skills_cased),
    "eligible" => $eligible,
    "eligibility_reasons" => $reasons,
    "student" => [
        "name" => $student['name'],
        "email" => $student['email'],
        "degree" => $student['degree'],
        "branch" => $student['branch'],
        "cpi" => $student['cpi']
    ],
    "vacancy" => [
        "job_title" => $vacancy['job_title'],
        "company_name" => $vacancy['company_name'],
        "cpi_e" => $vacancy['cpi_e']
    ]
]);

$conn->close();
?>
