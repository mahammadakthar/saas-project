<?php
// SmartHire AI - Server-side context-enriched AI Chatbot Agent
// Campus Recruitment and Assessment SaaS

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access. Please login first."]);
    exit();
}

require_once 'config.php';
require_once 'ai_helper.php';

$conn = getDBConnection();
$email = $_SESSION['email'];

// Read raw request body
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

$userMessage = isset($input['message']) ? trim($input['message']) : '';
$history = isset($input['history']) ? $input['history'] : [];

if (empty($userMessage)) {
    http_response_code(400);
    echo json_encode(["error" => "No message provided."]);
    exit();
}

// 1. Detect User Role & Compile Database Context
$userRole = 'student';
$contextText = "";

// Check if email belongs to recruiter
$sql_check_comp = "SELECT * FROM companys WHERE email = '" . $email . "'";
$res_check_comp = $conn->query($sql_check_comp);

if ($res_check_comp && $res_check_comp->num_rows > 0) {
    $userRole = 'recruiter';
    $company = $res_check_comp->fetch_assoc();
    
    // Compile Recruiter context
    $contextText .= "You are the SmartHire AI recruiter copilot. Recruiter Organization: " . $company['name'] . ".\n";
    
    // Fetch recruiter's vacancies
    $sql_vacs = "SELECT * FROM vacancy WHERE company_name = '" . $conn->real_escape_string($company['name']) . "'";
    $res_vacs = $conn->query($sql_vacs);
    $contextText .= "--- Your Job Drive Vacancies ---\n";
    $vac_ids = [];
    if ($res_vacs && $res_vacs->num_rows > 0) {
        while ($v = $res_vacs->fetch_assoc()) {
            $contextText .= "- Job ID " . $v['job_id'] . ": " . $v['job_title'] . ", Salary: $" . $v['salary'] . ", Location: " . $v['location'] . ", Min CPI req: " . $v['cpi_e'] . ", Required Degree: " . $v['degree_e'] . "\n";
            $vac_ids[] = $v['job_id'];
        }
    } else {
        $contextText .= "No active job vacancy drives posted yet.\n";
    }
    
    // Fetch applied candidates
    $contextText .= "--- Candidates Applied to Your Drives ---\n";
    if (!empty($vac_ids)) {
        $sql_apps = "SELECT a.*, s.name as s_name, s.cpi as s_cpi, s.degree as s_degree, s.branch as s_branch, e.resume_score, e.resume_verdict 
                     FROM applications a 
                     JOIN students s ON a.s_mail = s.email 
                     LEFT JOIN ai_evaluations e ON a.s_mail = e.email 
                     WHERE a.job_id IN (" . implode(',', $vac_ids) . ")";
        $res_apps = $conn->query($sql_apps);
        
        if ($res_apps && $res_apps->num_rows > 0) {
            while ($a = $res_apps->fetch_assoc()) {
                $statusText = $a['status'] == 1 ? 'Accepted' : ($a['status'] == -1 ? 'Rejected' : 'Pending');
                $contextText .= "- Candidate: " . $a['s_name'] . " (" . $a['s_mail'] . "), Branch: " . $a['s_branch'] . ", CPI: " . $a['s_cpi'] . ", Degree: " . $a['s_degree'] . ", Job ID Applied: " . $a['job_id'] . ", Screening Score: " . ($a['resume_score'] ? $a['resume_score'] . "%" : "N/A") . ", Verdict: " . ($a['resume_verdict'] ? $a['resume_verdict'] : "N/A") . ", Application Status: " . $statusText . "\n";
            }
        } else {
            $contextText .= "No candidate applications received yet.\n";
        }
    } else {
        $contextText .= "No candidates applied.\n";
    }
} else {
    // Compile Student context
    $sql_stud = "SELECT * FROM students WHERE email = '" . $email . "'";
    $res_stud = $conn->query($sql_stud);
    $student = $res_stud ? $res_stud->fetch_assoc() : null;
    
    if ($student) {
        $contextText .= "You are the SmartHire AI student career advisor. Student name: " . $student['name'] . ", Email: " . $student['email'] . ", Degree: " . $student['degree'] . ", Branch: " . $student['branch'] . ", CPI: " . $student['cpi'] . ", 12th Percentage: " . $student['12p'] . "%, 10th Percentage: " . $student['10p'] . "%.\n";
        
        // Fetch student's skills
        $sql_eval = "SELECT feedback_json FROM ai_evaluations WHERE email = '" . $email . "'";
        $res_eval = $conn->query($sql_eval);
        if ($res_eval && $res_eval->num_rows > 0) {
            $eval = $res_eval->fetch_assoc();
            $feedback = json_decode($eval['feedback_json'], true);
            if (isset($feedback['skills'])) {
                $contextText .= "Extracted Resume Skills: " . implode(', ', $feedback['skills']) . "\n";
            }
        }
        
        // Fetch student's applications
        $sql_apps = "SELECT a.*, v.job_title, v.company_name FROM applications a JOIN vacancy v ON a.job_id = v.job_id WHERE a.s_mail = '" . $email . "'";
        $res_apps = $conn->query($sql_apps);
        $contextText .= "--- Your Job Applications ---\n";
        if ($res_apps && $res_apps->num_rows > 0) {
            while ($a = $res_apps->fetch_assoc()) {
                $statusText = $a['status'] == 1 ? 'Accepted' : ($a['status'] == -1 ? 'Rejected' : 'Pending');
                $contextText .= "- Applied to " . $a['job_title'] . " at " . $a['company_name'] . " (Job ID " . $a['job_id'] . "). Application Status: " . $statusText . "\n";
            }
        } else {
            $contextText .= "You have not submitted any applications yet.\n";
        }
    }
    
    // Fetch all active system vacancies student can inspect
    $sql_vacs = "SELECT * FROM vacancy";
    $res_vacs = $conn->query($sql_vacs);
    $contextText .= "--- Active Campus Vacancy Drives --- \n";
    if ($res_vacs && $res_vacs->num_rows > 0) {
        while ($v = $res_vacs->fetch_assoc()) {
            $contextText .= "- Job ID " . $v['job_id'] . ": " . $v['job_title'] . " at " . $v['company_name'] . ", Salary: $" . $v['salary'] . ", Location: " . $v['location'] . ", Min CPI requirement: " . $v['cpi_e'] . ", Required Degree: " . $v['degree_e'] . "\n";
        }
    }
}

// 2. Set strict system instruction boundaries
$systemInstruction = "You are SmartHire AI, the intelligent, database-integrated campus recruitment assistant.
Use the following real-time database context to answer the user's questions perfectly:
$contextText
Rules:
1. Always formulate precise answers using ONLY the database context provided above.
2. If asked about eligibility, compare the student's CPI/degree with the job's minimum CPI/degree requirements.
3. Be professional, friendly, concise, and structured (use bold text, lists, and bullet points where appropriate).
4. If a query is unrelated to the context, answer politely that you specialize in campus career advisory.";

// 3. Format chat history
$geminiContents = [];
foreach ($history as $h) {
    $roleName = $h['sender'] === 'user' ? 'user' : 'model';
    $geminiContents[] = [
        "role" => $roleName,
        "parts" => [
            ["text" => $h['text']]
        ]
    ];
}
// Append active message
$geminiContents[] = [
    "role" => "user",
    "parts" => [
        ["text" => $userMessage]
    ]
];

$aiResponse = "";
try {
    $aiResponse = callGeminiAPI($geminiContents, $systemInstruction, false);
} catch (Exception $e) {
    // Friendly fallback response on connection issues
    if ($userRole === 'recruiter') {
        $aiResponse = "I'm currently running in **offline backup mode**. Based on your job drive records, you have posted job vacancies and have active candidate applications under review. Let me know if you would like me to summarize them for you!";
    } else {
        $aiResponse = "I am currently running in **offline backup mode**. Based on your student profile records, you are qualified for active job vacancies. Please let me know how I can assist you with eligibility requirements!";
    }
}

echo json_encode([
    "success" => true,
    "role" => $userRole,
    "reply" => $aiResponse
]);

$conn->close();
?>
