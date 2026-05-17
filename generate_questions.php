<?php
// SmartHire AI - Server-side Interview Question Generator with caching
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

$role = isset($_REQUEST['role']) ? trim($_REQUEST['role']) : 'Software Engineer';
$skills = isset($_REQUEST['skills']) ? trim($_REQUEST['skills']) : 'PHP, JavaScript, SQL';
$difficulty = isset($_REQUEST['difficulty']) ? trim($_REQUEST['difficulty']) : 'Medium';

if (empty($role)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing job role."]);
    exit();
}

// 1. Check local file cache to prevent API duplicate latency
$cacheDir = __DIR__ . '/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0777, true);
}

$cacheKey = md5(strtolower($role . '|' . $skills . '|' . $difficulty));
$cacheFile = $cacheDir . '/' . $cacheKey . '.json';

if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 86400)) { // 24 hours cache TTL
    $cachedData = file_get_contents($cacheFile);
    echo json_encode([
        "success" => true,
        "cached" => true,
        "data" => json_decode($cachedData, true)
    ]);
    exit();
}

// 2. Call Google Gemini API
$systemInstruction = "You are a professional recruiting coordinator and tech lead at a top tech company. Generate exactly 5 Technical questions, 5 Aptitude questions, and 5 HR/Behavioral questions for the role of $role with required skills: $skills and difficulty level: $difficulty.
Your response MUST be ONLY valid JSON matching this exact structure:
{
  \"technical\": [
    {\"q\": \"Question 1\", \"a\": \"Detailed Answer 1\"},
    {\"q\": \"Question 2\", \"a\": \"Detailed Answer 2\"}
  ],
  \"aptitude\": [
    {\"q\": \"Question 1\", \"a\": \"Detailed Answer 1\"}
  ],
  \"hr\": [
    {\"q\": \"Question 1\", \"a\": \"Detailed Answer 1\"}
  ]
}
Do not wrap JSON in markdown code blocks. Ensure questions are highly professional and answers are comprehensive.";

$parsedData = null;
try {
    $rawResponse = callGeminiAPI("Generate the interview questions.", $systemInstruction, true);
    
    if (strpos($rawResponse, '```') !== false) {
        $rawResponse = preg_replace('/```(?:json)?|```/', '', $rawResponse);
    }
    $rawResponse = trim($rawResponse);
    
    $parsedData = json_decode($rawResponse, true);
    
    if (!$parsedData || !isset($parsedData['technical']) || !isset($parsedData['aptitude']) || !isset($parsedData['hr'])) {
        throw new Exception("Invalid JSON structure returned by Gemini API.");
    }
    
    // Save to Cache
    @file_put_contents($cacheFile, json_encode($parsedData));
    
} catch (Exception $e) {
    // Fallback: Return a high-quality static question set based on selected role
    $fallbackData = [
        "technical" => [
            [
                "q" => "What is the difference between synchronous and asynchronous execution in " . explode(',', $skills)[0] . "?",
                "a" => "Synchronous execution happens sequentially, blocking further commands until complete. Asynchronous execution allows tasks to run in parallel without blocking the main event thread."
            ],
            [
                "q" => "Explain the core principles of Object-Oriented Programming (OOP) and how they benefit code architectures.",
                "a" => "Encapsulation, Inheritance, Polymorphism, and Abstraction. These help separate concerns, enable code reusability, and reduce debugging complexity."
            ],
            [
                "q" => "How would you optimize an extremely slow SQL query in a production relational database?",
                "a" => "Analyze execution plans (EXPLAIN), ensure indexes are built on primary/foreign keys used in JOIN/WHERE filters, avoid SELECT *, and normalize/denormalize tables logically."
            ],
            [
                "q" => "Describe MVC (Model-View-Controller) structure and why it is widely used in web applications.",
                "a" => "Separates data models, user interface presentation, and backend control logic. Makes collaborative development faster and simplifies testing."
            ],
            [
                "q" => "What are the security best practices to prevent SQL Injection and Cross-Site Scripting (XSS) in backend APIs?",
                "a" => "Use prepared statements with parameterized inputs for SQL, filter and sanitize raw text inputs, and htmlspecialchars() encode output values before printing them."
            ]
        ],
        "aptitude" => [
            [
                "q" => "A company has double the number of employees this month compared to last. If they have 120 employees now, how many did they have last month?",
                "a" => "60 employees."
            ],
            [
                "q" => "If 5 machines take 5 minutes to make 5 widgets, how long would it take 100 machines to make 100 widgets?",
                "a" => "5 minutes (each machine takes 5 minutes to make 1 widget)."
            ],
            [
                "q" => "A project has 3 phases. Phase A is finished in 4 days, Phase B in double the time of Phase A, and Phase C in half the time of Phase B. What is the total timeline?",
                "a" => "Phase A = 4 days, Phase B = 8 days, Phase C = 4 days. Total timeline = 16 days."
            ]
        ],
        "hr" => [
            [
                "q" => "Why are you interested in joining our company and how does this role fit your career aspirations?",
                "a" => "To work on cutting-edge systems, learn from seasoned industry engineers, and contribute technical knowledge to solve real-world SaaS challenges."
            ],
            [
                "q" => "Describe a situation where you had a disagreement with a team member. How did you resolve it?",
                "a" => "Discussed technical trade-offs objectively using data rather than personal opinions, compromised on standard specifications, and focused on target milestones."
            ],
            [
                "q" => "How do you manage stress and prioritize deadlines when you have multiple competing tasks?",
                "a" => "Maintain a structured tasks checklist, separate high-impact deliverables from low-impact items, and communicate delay indicators early to team leads."
            ]
        ]
    ];
    
    $parsedData = $fallbackData;
}

echo json_encode([
    "success" => true,
    "cached" => false,
    "data" => $parsedData
]);
?>
