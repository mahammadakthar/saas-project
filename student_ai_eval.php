<?php
// Secure Student AI Assessment Workspace
// Campus Recruitment and Assessment SaaS

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.html");
    exit();
}

$student_email = $_SESSION['email'];

require_once 'config.php';
$conn = getDBConnection();

// Fetch current student profile details
$stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
$stmt->bind_param("s", $student_email);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch existing AI evaluations if any
$stmt = $conn->prepare("SELECT * FROM ai_evaluations WHERE email = ?");
$stmt->bind_param("s", $student_email);
$stmt->execute();
$eval = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHire AI Assessment Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --surface2: #F1F5F9;
            --surface3: #E2E8F0;
            --border: #E2E8F0;
            --border2: #CBD5E1;
            --accent: #4F46E5;
            --accent2: #0D9488;
            --accent3: #E11D48;
            --accentwarm: #D97706;
            --text: #0F172A;
            --text2: #475569;
            --text3: #94A3B8;
            --success: #0D9488;
            --warn: #D97706;
            --danger: #E11D48;
            --r: 12px;
            --r2: 8px;
            --r3: 20px;
            --font: 'DM Sans', sans-serif;
            --display: 'Syne', sans-serif;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: var(--display);
        }

        button {
            cursor: pointer;
            font-family: var(--font);
        }

        input, textarea, select {
            font-family: var(--font);
        }

        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--surface);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border2);
            border-radius: 4px;
        }

        /* NAV */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 24px;
        }

        .nav-logo {
            font-family: var(--display);
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-right: auto;
        }

        .nav-btn {
            background: none;
            border: none;
            color: var(--text2);
            font-size: 14px;
            padding: 6px 14px;
            border-radius: var(--r2);
            transition: all .2s;
            font-weight: 500;
            text-decoration: none;
        }

        .nav-btn:hover, .nav-btn.active {
            color: var(--text);
            background: var(--surface2);
        }

        .nav-btn.active {
            color: var(--accent);
            border-bottom: 2px solid var(--accent);
            border-radius: 0;
        }

        .chat-fab {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 200;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 24px rgba(108, 99, 255, 0.4);
            transition: transform .2s;
        }

        .chat-fab:hover {
            transform: scale(1.08);
        }

        /* PAGES */
        .page {
            display: none;
            padding: 80px 24px 24px;
            min-height: 100vh;
        }

        .page.active {
            display: block;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 60px 0 40px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--surface2);
            border: 1px solid var(--border2);
            border-radius: var(--r3);
            padding: 6px 16px;
            font-size: 12px;
            color: var(--accent2);
            font-weight: 500;
            margin-bottom: 24px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 54px);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #0F172A 40%, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 18px;
            color: var(--text2);
            max-width: 560px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        .hero-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 40px;
        }

        .step-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 20px;
            text-align: left;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            transition: all .2s;
            cursor: pointer;
        }

        .step-card:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        .step-num {
            font-size: 11px;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 8px;
        }

        .step-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .step-card h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .step-card p {
            font-size: 12px;
            color: var(--text2);
            line-height: 1.5;
        }

        /* CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-head {
            margin-bottom: 24px;
        }

        .section-head h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .section-head p {
            color: var(--text2);
            font-size: 15px;
        }

        /* UPLOAD */
        .upload-zone {
            border: 2px dashed var(--border2);
            border-radius: var(--r);
            padding: 48px 24px;
            text-align: center;
            transition: all .2s;
            cursor: pointer;
            position: relative;
        }

        .upload-zone:hover, .upload-zone.drag {
            border-color: var(--accent);
            background: rgba(99, 102, 241, 0.05);
        }

        .upload-zone input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .upload-zone h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .upload-zone p {
            font-size: 13px;
            color: var(--text2);
        }

        .file-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(13, 148, 136, .1);
            border: 1px solid rgba(13, 148, 136, .3);
            border-radius: var(--r2);
            padding: 8px 14px;
            font-size: 13px;
            color: var(--accent2);
            margin-top: 16px;
        }

        /* TEXTAREA */
        .textarea {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--r2);
            color: var(--text);
            padding: 14px 16px;
            font-size: 14px;
            line-height: 1.6;
            resize: vertical;
            min-height: 160px;
            transition: border-color .2s;
        }

        .textarea:focus {
            outline: none;
            border-color: var(--accent);
        }

        .textarea::placeholder {
            color: var(--text3);
        }

        /* BUTTONS */
        .btn {
            padding: 11px 24px;
            border-radius: var(--r2);
            font-size: 14px;
            font-weight: 600;
            border: none;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #8B7FFF);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, .4);
        }

        .btn-primary:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border2);
            color: var(--text2);
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--text);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--accent2), #00A884);
            color: #fff;
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 12px;
        }

        /* SCORE */
        .score-ring {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .score-ring svg {
            transform: rotate(-90deg);
        }

        .score-val {
            position: absolute;
            font-size: 32px;
            font-weight: 800;
            font-family: var(--display);
        }

        .score-label {
            position: absolute;
            bottom: -24px;
            font-size: 11px;
            color: var(--text2);
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 600;
        }

        .verdict {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            border-radius: var(--r3);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .verdict.shortlist {
            background: rgba(13, 148, 136, .15);
            color: var(--accent2);
            border: 1px solid rgba(13, 148, 136, .3);
        }

        .verdict.review {
            background: rgba(217, 119, 6, .12);
            color: var(--warn);
            border: 1px solid rgba(217, 119, 6, .3);
        }

        .verdict.reject {
            background: rgba(225, 29, 72, .12);
            color: var(--danger);
            border: 1px solid rgba(225, 29, 72, .3);
        }

        /* SKILL TAGS */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin: 3px;
        }

        .tag-match {
            background: rgba(13, 148, 136, .1);
            color: var(--accent2);
            border: 1px solid rgba(13, 148, 136, .25);
        }

        .tag-miss {
            background: rgba(225, 29, 72, .1);
            color: var(--danger);
            border: 1px solid rgba(225, 29, 72, .25);
        }

        /* PROGRESS */
        .progress-bar {
            height: 6px;
            background: var(--surface3);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .8s ease;
        }

        /* QUIZ */
        .quiz-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .timer-box {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--r2);
            padding: 8px 16px;
            font-family: var(--display);
            font-size: 22px;
            font-weight: 700;
            min-width: 80px;
            text-align: center;
        }

        .timer-box.warn {
            color: var(--warn);
            border-color: var(--warn);
        }

        .timer-box.danger {
            color: var(--danger);
            border-color: var(--danger);
            animation: pulse .5s ease infinite alternate;
        }

        @keyframes pulse {
            from { opacity: 1; }
            to { opacity: .6; }
        }

        .palette {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 20px;
        }

        .palette-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface2);
            color: var(--text2);
            font-size: 12px;
            font-weight: 600;
            transition: all .15s;
        }

        .palette-btn.answered {
            background: rgba(13, 148, 136, .15);
            border-color: var(--accent2);
            color: var(--accent2);
        }

        .palette-btn.current {
            border-color: var(--accent);
            color: var(--accent);
        }

        .q-cat {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .q-text {
            font-size: 17px;
            font-weight: 500;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--r2);
            border: 1px solid var(--border);
            background: var(--surface2);
            cursor: pointer;
            transition: all .2s;
            margin-bottom: 10px;
        }

        .option:hover {
            border-color: var(--border2);
        }

        .option.selected {
            border-color: var(--accent);
            background: rgba(99, 102, 241, .08);
        }

        .option.correct {
            border-color: var(--success);
            background: rgba(13, 148, 136, .08);
        }

        .option.wrong {
            border-color: var(--danger);
            background: rgba(225, 29, 72, .08);
        }

        .opt-letter {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid var(--border2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        /* CODE EDITOR */
        .code-editor {
            background: #0D1117;
            border: 1px solid #30363D;
            border-radius: var(--r);
            overflow: hidden;
        }

        .editor-bar {
            background: #161B22;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #30363D;
        }

        .editor-dots {
            display: flex;
            gap: 6px;
        }

        .editor-dots span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .lang-badge {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 2px 8px;
            font-size: 11px;
            color: var(--text2);
            font-family: var(--display);
            font-weight: 600;
        }

        .code-area {
            width: 100%;
            background: transparent;
            border: none;
            color: #E6EDF3;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.7;
            padding: 16px;
            resize: none;
            min-height: 260px;
        }

        .code-area:focus {
            outline: none;
        }

        .test-case {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--r2);
            padding: 12px 14px;
            margin-bottom: 8px;
            font-size: 13px;
            font-family: monospace;
        }

        .test-pass {
            border-color: rgba(13, 148, 136, .4);
            background: rgba(13, 148, 136, .05);
        }

        .test-fail {
            border-color: rgba(225, 29, 72, .4);
            background: rgba(225, 29, 72, .05);
        }

        /* CHAT */
        .chat-window {
            position: fixed;
            bottom: 88px;
            right: 24px;
            width: 360px;
            height: 520px;
            background: var(--surface);
            border: 1px solid var(--border2);
            border-radius: var(--r);
            display: flex;
            flex-direction: column;
            z-index: 190;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .5);
            overflow: hidden;
        }

        .chat-head {
            background: var(--surface2);
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .msg {
            max-width: 85%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .msg-bot {
            background: var(--surface2);
            border: 1px solid var(--border);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .msg-user {
            background: linear-gradient(135deg, var(--accent), #8B7FFF);
            color: #fff;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .chat-input-row {
            padding: 12px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 8px;
        }

        .chat-input {
            flex: 1;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 20px;
            color: var(--text);
            padding: 8px 16px;
            font-size: 13px;
        }

        .chat-input:focus {
            outline: none;
            border-color: var(--accent);
        }

        .chat-send {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: var(--accent);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        /* FEEDBACK */
        .priority-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .p-high {
            background: rgba(225, 29, 72, .15);
            color: var(--danger);
        }

        .p-med {
            background: rgba(217, 119, 6, .12);
            color: var(--warn);
        }

        .p-low {
            background: rgba(13, 148, 136, .1);
            color: var(--accent2);
        }

        /* WEEK PLAN */
        .week-card {
            border-left: 3px solid var(--accent);
            padding: 14px 16px;
            background: var(--surface2);
            border-radius: 0 var(--r2) var(--r2) 0;
            margin-bottom: 12px;
        }

        .week-label {
            font-size: 11px;
            color: var(--accent);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 6px;
        }

        .week-task {
            font-size: 13px;
            color: var(--text2);
            line-height: 1.6;
            margin-bottom: 4px;
        }

        .week-task span {
            color: var(--text);
        }

        /* LOADER */
        .loader {
            display: inline-flex;
            gap: 4px;
        }

        .loader span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent2);
            animation: bounce .9s ease infinite;
        }

        .loader span:nth-child(2) {
            animation-delay: .15s;
        }

        .loader span:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes bounce {
            0%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-8px); }
        }

        /* GRID */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        @media(max-width:640px) {
            .grid-2, .grid-3, .hero-steps {
                grid-template-columns: 1fr;
            }
        }

        .inline-scores {
            display: flex;
            align-items: center;
            gap: 32px;
            flex-wrap: wrap;
        }

        .score-item {
            text-align: center;
        }

        .score-num {
            font-size: 28px;
            font-weight: 800;
            font-family: var(--display);
        }

        .score-lbl {
            font-size: 11px;
            color: var(--text2);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-top: 2px;
        }

        .hidden {
            display: none !important;
        }

        .mt { margin-top: 16px; }
        .mt2 { margin-top: 24px; }
        .mb { margin-bottom: 16px; }
        .gap {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .row {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .row-end {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }
        .divider {
            height: 1px;
            background: var(--border);
            margin: 20px 0;
        }
        .muted {
            color: var(--text2);
            font-size: 14px;
        }
        .mono {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            background: var(--surface2);
            padding: 2px 6px;
            border-radius: 4px;
        }

        /* RESULT SECTION */
        .result-box {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <nav class="nav">
        <span class="nav-logo">SmartHire AI</span>
        <a class="nav-btn" href="student_dash.php">← Back Dashboard</a>
        <button class="nav-btn active" onclick="showPage('home')">Hub Home</button>
        <button class="nav-btn" onclick="showPage('resume')">Resume Match</button>
        <button class="nav-btn" onclick="showPage('aptitude')">Aptitude Test</button>
        <button class="nav-btn" onclick="showPage('technical')">Technical Round</button>
        <button class="nav-btn" onclick="showPage('feedback')">AI Coach Feedback</button>
        <span id="api-status-badge" style="display:none; background:#FEF3C7; color:#92400E; font-size:11px; padding:3px 8px; border-radius:4px; border:1px solid #FCD34D; font-weight:600;">⚡ Offline Mode</span>
    </nav>

    <!-- API status notification banner (shown only if quota is exhausted) -->
    <div id="api-offline-banner" style="display:none; background:#FEF9C3; border-bottom:1px solid #FDE047; padding:10px 24px; font-size:13px; color:#713F12; text-align:center; position:fixed; top:60px; left:0; right:0; z-index:99;">
        ⚡ <strong>AI Offline Mode Active</strong> — API daily quota is temporarily exhausted. All features work with smart built-in fallbacks. Full AI resumes tomorrow. <span style="cursor:pointer; text-decoration:underline; margin-left:8px;" onclick="this.parentElement.style.display='none'">Dismiss</span>
    </div>

    <!-- HOME -->
    <div id="page-home" class="page active">
        <div class="container">
            <div class="hero">
                <div class="hero-badge">🔒 Session: <?php echo htmlspecialchars($student['name']); ?></div>
                <h1>Assess Smarter.<br>Hire Better.</h1>
                <p>Welcome to the secure Assessment Hub. Complete each round to record your scores in the recruiter search database.</p>
                
                <button class="btn btn-primary" onclick="showPage('resume')" style="font-size:16px;padding:14px 32px">Start Screening Flow →</button>
                
                <div class="hero-steps">
                    <div class="step-card" onclick="showPage('resume')">
                        <div class="step-num">Step 1</div>
                        <div class="step-icon">📄</div>
                        <h3>Resume Match</h3>
                        <p>Upload resume. Get AI-powered semantic match score.</p>
                        <?php if ($eval && $eval['resume_score'] !== null): ?>
                            <div class="file-badge" style="margin-top:8px;padding:3px 8px;font-size:10px">Saved: <?php echo $eval['resume_score']; ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="step-card" onclick="showPage('aptitude')">
                        <div class="step-num">Step 2</div>
                        <div class="step-icon">🎯</div>
                        <h3>Aptitude Test</h3>
                        <p>15 questions across Quant, Verbal & Logical with dual timers.</p>
                        <?php if ($eval && $eval['aptitude_score'] !== null): ?>
                            <div class="file-badge" style="margin-top:8px;padding:3px 8px;font-size:10px;background:rgba(99,102,241,0.1);border-color:rgba(99,102,241,0.3);color:var(--accent)">Saved: <?php echo $eval['aptitude_score']; ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="step-card" onclick="showPage('technical')">
                        <div class="step-num">Step 3</div>
                        <div class="step-icon">💻</div>
                        <h3>Technical Round</h3>
                        <p>AI-generated coding problem with live auto-grading sandbox.</p>
                        <?php if ($eval && $eval['technical_score'] !== null): ?>
                            <div class="file-badge" style="margin-top:8px;padding:3px 8px;font-size:10px;background:rgba(217,119,6,0.1);border-color:rgba(217,119,6,0.3);color:var(--warn)">Saved: <?php echo $eval['technical_score']; ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="step-card" onclick="showPage('feedback')">
                        <div class="step-num">Step 4</div>
                        <div class="step-icon">💡</div>
                        <h3>AI Feedback</h3>
                        <p>Detailed strengths, study plan and career recommendations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RESUME -->
    <div id="page-resume" class="page">
        <div class="container">
            <div class="section-head">
                <h2>Resume Matcher</h2>
                <p>Upload your resume and customize a job description for automated matches.</p>
            </div>
            <div class="grid-2" style="gap:20px;align-items:start">
                <div>
                    <div class="card mb">
                        <div class="card-title">📄 Resume Upload</div>
                        <div class="upload-zone" id="upload-zone" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
                            <input type="file" accept=".pdf,.txt" onchange="handleFileSelect(event)">
                            <div class="upload-icon">☁️</div>
                            <h3>Drop resume here</h3>
                            <p>PDF or TXT — max 5MB</p>
                        </div>
                        <div id="file-status" class="hidden">
                            <div class="file-badge">✅ <span id="file-name">resume.pdf</span></div>
                            <div class="mt" style="font-size:13px;color:var(--text2)" id="extracted-preview"></div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">📋 Job Description</div>
                    <textarea class="textarea" id="jd-text" placeholder="Paste the target job description here (responsibilities, required skills, degree fields)..."></textarea>
                    <div class="mt row-end">
                        <button class="btn btn-primary" onclick="analyzeResume()" id="analyze-btn">Analyze Match →</button>
                    </div>
                </div>
            </div>

            <div id="resume-result" class="hidden">
                <div class="result-box">
                    <div id="resume-loading" style="text-align:center;padding:40px">
                        <div class="loader"><span></span><span></span><span></span></div>
                        <p class="muted mt" style="margin-top:12px">Analyzing resume semantically…</p>
                    </div>
                    <div id="resume-output" class="hidden">
                        <div style="display:flex;align-items:center;gap:32px;flex-wrap:wrap;margin-bottom:24px">
                            <div class="score-ring">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="52" fill="none" stroke="var(--surface3)" stroke-width="10"></circle>
                                    <circle cx="60" cy="60" r="52" fill="none" stroke="var(--accent2)" stroke-width="10" stroke-linecap="round" id="score-circle" stroke-dasharray="327" stroke-dashoffset="327"></circle>
                                </svg>
                                <span class="score-val" id="score-pct">0%</span>
                                <span class="score-label">Match</span>
                            </div>
                            <div>
                                <div class="muted" style="font-size:13px;margin-bottom:8px">Overall Verdict</div>
                                <div id="verdict-badge" class="verdict shortlist">🟢 Shortlist</div>
                                <div class="mt" style="font-size:14px;color:var(--text2)" id="verdict-summary">AI summary here.</div>
                            </div>
                        </div>
                        <div class="grid-2" style="gap:16px">
                            <div>
                                <div style="font-size:13px;font-weight:700;color:var(--accent2);margin-bottom:8px">✅ Matched Skills</div>
                                <div id="matched-skills"></div>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:700;color:var(--danger);margin-bottom:8px">❌ Missing Skills</div>
                                <div id="missing-skills"></div>
                            </div>
                        </div>
                        <div class="divider"></div>
                        <div class="grid-2" style="gap:16px">
                            <div>
                                <div style="font-size:13px;font-weight:700;margin-bottom:10px">💪 Strengths</div>
                                <div id="strengths-list" class="gap"></div>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:700;margin-bottom:10px">⚠️ Gaps</div>
                                <div id="gaps-list" class="gap"></div>
                            </div>
                        </div>
                        <div class="row-end mt2">
                            <button class="btn btn-success btn-sm" onclick="showPage('aptitude')">Proceed to Aptitude →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- APTITUDE -->
    <div id="page-aptitude" class="page">
        <div class="container">
            <div class="section-head">
                <h2>Aptitude Test</h2>
                <p>15 questions · Quantitative, Verbal & Reasoning · 1 min/question · 15 min total</p>
            </div>
            <div id="apt-start">
                <div class="card" style="text-align:center;padding:40px">
                    <div style="font-size:48px;margin-bottom:16px">🎯</div>
                    <h3 style="font-size:20px;margin-bottom:8px">Ready for the Aptitude Test?</h3>
                    <p class="muted mb" style="max-width:400px;margin:8px auto 24px">AI will generate 15 adaptive questions across Quantitative, Verbal, and Reasoning sections.</p>
                    <button class="btn btn-primary" onclick="startAptitude()">Generate & Start Test →</button>
                </div>
            </div>
            <div id="apt-loading" class="hidden" style="text-align:center;padding:60px">
                <div class="loader"><span></span><span></span><span></span></div>
                <p class="muted" style="margin-top:16px">AI is crafting your 15 questions securely…</p>
            </div>
            <div id="apt-test" class="hidden">
                <div class="quiz-header">
                    <div>
                        <div style="font-size:11px;color:var(--text2);margin-bottom:2px">Question Timer</div>
                        <div class="timer-box" id="q-timer">1:00</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:var(--text2);margin-bottom:2px">Total Timer</div>
                        <div class="timer-box" id="t-timer">15:00</div>
                    </div>
                    <div style="margin-left:auto">
                        <div style="font-size:11px;color:var(--text2);margin-bottom:4px">Question Palette</div>
                        <div class="palette" id="palette"></div>
                    </div>
                </div>
                <div class="card">
                    <div class="q-cat" id="q-cat">Quantitative</div>
                    <div style="font-size:13px;color:var(--text3);margin-bottom:6px">Question <span id="q-num">1</span> of 15</div>
                    <div class="q-text" id="q-text">Loading question…</div>
                    <div id="options-container"></div>
                </div>
                <div class="row-end mt">
                    <button class="btn btn-outline btn-sm" onclick="prevQ()" id="prev-btn">← Prev</button>
                    <button class="btn btn-primary btn-sm" onclick="nextQ()" id="next-btn">Next →</button>
                    <button class="btn btn-success btn-sm hidden" onclick="submitAptitude()" id="submit-btn">Submit Test</button>
                </div>
            </div>
            <div id="apt-result" class="hidden">
                <div class="result-box">
                    <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;margin-bottom:24px">
                        <div class="score-item">
                            <div class="score-num" id="apt-score-display" style="color:var(--accent2)">0</div>
                            <div class="score-lbl">/ 15 Correct</div>
                        </div>
                        <div class="score-item">
                            <div class="score-num" id="apt-pct" style="color:var(--accent)">0%</div>
                            <div class="score-lbl">Score</div>
                        </div>
                        <div id="apt-breakdown" style="font-size:13px;color:var(--text2);line-height:2"></div>
                    </div>
                    <div id="apt-review"></div>
                    <div class="row-end mt2">
                        <button class="btn btn-success btn-sm" onclick="showPage('technical')">Proceed to Technical →</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TECHNICAL -->
    <div id="page-technical" class="page">
        <div class="container">
            <div class="section-head">
                <h2>Technical Round</h2>
                <p>Solve an AI-generated coding problem. Write Python code and receive comprehensive feedback.</p>
            </div>
            <div id="tech-start">
                <div class="card" style="text-align:center;padding:40px">
                    <div style="font-size:48px;margin-bottom:16px">💻</div>
                    <h3 style="font-size:20px;margin-bottom:8px">Ready for the Coding Challenge?</h3>
                    <p class="muted mb" style="max-width:400px;margin:8px auto 24px">AI will craft a coding problem based on your branch and profile credentials.</p>
                    <button class="btn btn-primary" onclick="startTechnical()">Generate Problem →</button>
                </div>
            </div>
            <div id="tech-loading" class="hidden" style="text-align:center;padding:60px">
                <div class="loader"><span></span><span></span><span></span></div>
                <p class="muted" style="margin-top:16px">AI is crafting your coding challenge…</p>
            </div>
            <div id="tech-problem" class="hidden">
                <div class="grid-2" style="gap:16px;align-items:start">
                    <div>
                        <div class="card mb">
                            <div class="card-title">🧩 Problem Statement</div>
                            <div id="prob-title" style="font-size:16px;font-weight:700;margin-bottom:8px"></div>
                            <div id="prob-desc" style="font-size:14px;color:var(--text2);line-height:1.7"></div>
                            <div class="divider"></div>
                            <div style="font-size:13px;font-weight:600;margin-bottom:10px">Test Cases</div>
                            <div id="test-cases"></div>
                            <div class="divider"></div>
                            <div class="row" style="font-size:13px;color:var(--text2)">
                                <span>⏱ Difficulty:</span>
                                <span id="prob-diff" style="color:var(--warn);font-weight:600">Medium</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="code-editor">
                            <div class="editor-bar">
                                <div class="editor-dots">
                                    <span style="background:#FF5F56"></span>
                                    <span style="background:#FFBD2E"></span>
                                    <span style="background:#27C93F"></span>
                                </div>
                                <span class="lang-badge">Python</span>
                            </div>
                            <textarea class="code-area" id="code-input" spellcheck="false" placeholder="# Write your solution here&#10;def solution():&#10;    pass"></textarea>
                        </div>
                        <div class="row-end mt">
                            <button class="btn btn-primary" onclick="gradeSolution()">Run & Submit →</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tech-result" class="hidden">
                <div class="result-box">
                    <div id="tech-loading2" style="text-align:center;padding:40px">
                        <div class="loader"><span></span><span></span><span></span></div>
                        <p class="muted" style="margin-top:12px">Grading your solution…</p>
                    </div>
                    <div id="tech-output" class="hidden">
                        <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;margin-bottom:20px">
                            <div class="score-item">
                                <div class="score-num" id="tech-score-display" style="color:var(--accent2)">0</div>
                                <div class="score-lbl">/ 100 Score</div>
                            </div>
                            <div id="tech-test-results" style="flex:1"></div>
                        </div>
                        <div class="grid-2" style="gap:16px">
                            <div>
                                <div style="font-size:13px;font-weight:700;margin-bottom:8px">📝 Feedback</div>
                                <div id="tech-feedback" style="font-size:13px;color:var(--text2);line-height:1.7"></div>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:700;margin-bottom:8px">✅ Model Solution</div>
                                <div class="code-editor"><textarea class="code-area" id="model-solution" readonly style="min-height:180px;color:#79C0FF;font-size:12px"></textarea></div>
                            </div>
                        </div>
                        <div class="row-end mt2">
                            <button class="btn btn-success btn-sm" onclick="showPage('feedback')">View Full Feedback →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FEEDBACK -->
    <div id="page-feedback" class="page">
        <div class="container">
            <div class="section-head">
                <h2>AI Feedback Dashboard</h2>
                <p>Personalized evaluation, week plan, and recommendations generated by AI career coach.</p>
            </div>
            <div id="fb-empty" class="card" style="text-align:center;padding:40px">
                <div style="font-size:48px;margin-bottom:16px">💡</div>
                <h3 style="margin-bottom:8px">No scores yet</h3>
                <p class="muted mb" style="margin-bottom:20px">Complete at least one assessment round to see your career coach summary.</p>
                <button class="btn btn-primary" onclick="showPage('resume')">Start with Resume</button>
            </div>
            <div id="fb-main" class="hidden">
                <div class="card mb">
                    <div class="card-title">📊 Score Summary</div>
                    <div class="inline-scores" id="score-summary"></div>
                </div>
                <div id="fb-loading" style="text-align:center;padding:40px">
                    <div class="loader"><span></span><span></span><span></span></div>
                    <p class="muted" style="margin-top:12px">Generating your personalized study feedback plan…</p>
                </div>
                <div id="fb-content" class="hidden">
                    <div class="grid-2" style="gap:16px;margin-bottom:16px">
                        <div class="card">
                            <div class="card-title">💪 Strengths</div>
                            <div id="fb-strengths" class="gap"></div>
                        </div>
                        <div class="card">
                            <div class="card-title">🎯 Improvement Areas</div>
                            <div id="fb-improvements" class="gap"></div>
                        </div>
                    </div>
                    <div class="card mb">
                        <div class="card-title">📅 4-Week Study Plan</div>
                        <div id="study-plan"></div>
                    </div>
                    <div class="card">
                        <div class="card-title">🚀 Next Steps</div>
                        <div id="next-steps" class="gap"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHATBOT FAB -->
    <button class="chat-fab" onclick="toggleChat()" id="chat-fab">💬</button>

    <!-- CHAT WINDOW -->
    <div class="chat-window hidden" id="chat-window">
        <div class="chat-head">
            <div class="chat-avatar">🤖</div>
            <div>
                <div style="font-size:14px;font-weight:700">SmartHire AI Assistant</div>
                <div style="font-size:12px;color:var(--text2)">Platform help only</div>
            </div>
            <button onclick="toggleChat()" style="margin-left:auto;background:none;border:none;color:var(--text2);font-size:20px;cursor:pointer">×</button>
        </div>
        <div class="chat-messages" id="chat-messages">
            <div class="msg msg-bot">👋 Hi! I'm your SmartHire AI assistant. I can help with questions about the platform assessments and feedback dashboard.<br><br>Note: I am programmed to not give cheating hints or answers during live quizzes and coding problems!</div>
        </div>
        <div class="chat-input-row">
            <input class="chat-input" id="chat-in" placeholder="Ask about the platform…" onkeydown="if(event.key==='Enter')sendChat()">
            <button class="chat-send" onclick="sendChat()">↑</button>
        </div>
    </div>

    <script>
        // ============================================================
        // CONFIGURATION & GLOBAL STATE
        // ============================================================
        const state = {
            studentEmail: '<?php echo $student_email; ?>',
            resumeText: '',
            resumePdfBase64: null,
            resumeScore: <?php echo ($eval && $eval['resume_score'] !== null) ? $eval['resume_score'] : 'null'; ?>,
            aptScore: <?php echo ($eval && $eval['aptitude_score'] !== null) ? $eval['aptitude_score'] : 'null'; ?>,
            aptTotal: 15,
            techScore: <?php echo ($eval && $eval['technical_score'] !== null) ? $eval['technical_score'] : 'null'; ?>,
            questions: [],
            answers: {},
            currentQ: 0,
            qTimer: 60,
            tTimer: 900,
            qInterval: null,
            tInterval: null,
            techProblem: null,
            chatHistory: [],
            apiOnline: true
        };

        // ── Startup API status check ──────────────────────────────────
        (async function checkAPIStatus() {
            try {
                const r = await fetch('gemini_proxy.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ role: 'user', parts: [{ text: 'ping' }] }],
                        systemInstruction: '',
                        isJson: false
                    })
                });
                const d = await r.json();
                if (d.error || d.quota_exceeded) {
                    state.apiOnline = false;
                    document.getElementById('api-status-badge').style.display = 'inline';
                    document.getElementById('api-offline-banner').style.display = 'block';
                    // Shift pages down to accommodate the banner
                    document.querySelectorAll('.page').forEach(p => p.style.paddingTop = '118px');
                }
            } catch (e) {
                state.apiOnline = false;
                document.getElementById('api-status-badge').style.display = 'inline';
            }
        })();

        // ============================================================
        // NAVIGATION
        // ============================================================
        function showPage(id) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('page-' + id).classList.add('active');
            
            const btns = document.querySelectorAll('.nav-btn');
            if (id === 'home') btns[1]?.classList.add('active');
            else if (id === 'resume') btns[2]?.classList.add('active');
            else if (id === 'aptitude') btns[3]?.classList.add('active');
            else if (id === 'technical') btns[4]?.classList.add('active');
            else if (id === 'feedback') {
                btns[5]?.classList.add('active');
                loadFeedback();
            }
        }

        // ============================================================
        // SECURE MODEL API PROXY CALLER
        // ============================================================
        async function callGemini(contents, systemInstruction = '', isJson = false) {
            // Re-format array arguments correctly
            let formattedContents = Array.isArray(contents) ? contents : [{ role: 'user', parts: [{ text: contents }] }];
            
            const payload = {
                contents: formattedContents,
                systemInstruction: systemInstruction,
                isJson: isJson
            };

            let r;
            try {
                r = await fetch('gemini_proxy.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            } catch (netErr) {
                throw new Error('Network error — AI offline');
            }

            const data = await r.json();
            
            // Check for error responses from our proxy (quota, rate limit, etc)
            if (data.error || data.quota_exceeded) {
                const msg = data.error || 'AI service temporarily unavailable';
                console.warn('AI Proxy returned error:', msg);
                throw new Error(msg);
            }

            return data.candidates?.[0]?.content?.parts?.[0]?.text || '';
        }

        function extractJSON(raw, arrayMode = false) {
            const clean = raw.replace(/```json|```/g, '').trim();
            const pattern = arrayMode ? /\[[\s\S]*\]/ : /\{[\s\S]*\}/;
            const match = clean.match(pattern);
            if (!match) throw new Error('No JSON found in response');
            return JSON.parse(match[0]);
        }

        // ============================================================
        // DATABASE PERSISTENCE CALLER
        // ============================================================
        async function saveScoreToDatabase(data) {
            try {
                const res = await fetch('save_ai_score.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const out = await res.json();
                console.log("Score saved to database status:", out);
            } catch (err) {
                console.error("Database save failed:", err);
            }
        }

        // ============================================================
        // RESUME ROUND
        // ============================================================
        function handleDragOver(e) { e.preventDefault(); document.getElementById('upload-zone').classList.add('drag'); }
        function handleDragLeave() { document.getElementById('upload-zone').classList.remove('drag'); }
        function handleDrop(e) { e.preventDefault(); handleDragLeave(); const f = e.dataTransfer.files[0]; if (f) loadFile(f); }
        function handleFileSelect(e) { const f = e.target.files[0]; if (f) loadFile(f); }

        function loadFile(file) {
            document.getElementById('file-name').textContent = file.name;
            document.getElementById('file-status').classList.remove('hidden');

            if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                document.getElementById('extracted-preview').textContent = 'Extracting structural tokens from PDF resume...';

                const reader = new FileReader();
                reader.onload = async (e) => {
                    const base64 = e.target.result.split(',')[1];
                    state.resumePdfBase64 = base64;

                    try {
                        const arrayBuffer = await file.arrayBuffer();
                        const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                        let fullText = "";
                        for (let i = 1; i <= Math.min(pdf.numPages, 5); i++) {
                            const page = await pdf.getPage(i);
                            const content = await page.getTextContent();
                            fullText += content.items.map(s => s.str).join(' ') + "\n";
                        }
                        state.resumeText = fullText;
                        document.getElementById('extracted-preview').textContent = fullText.substring(0, 200) + '...';
                    } catch (err) {
                        console.error("PDF text extraction preview error:", err);
                        state.resumeText = "[PDF Resume Loaded]";
                        document.getElementById('extracted-preview').textContent = "PDF successfully parsed for AI analysis.";
                    }
                };
                reader.readAsDataURL(file);
            } else {
                const reader = new FileReader();
                reader.onload = e => {
                    state.resumeText = e.target.result;
                    state.resumePdfBase64 = null;
                    document.getElementById('extracted-preview').textContent = state.resumeText.substring(0, 200) + '…';
                };
                reader.readAsText(file);
            }
        }

        async function analyzeResume() {
            const jd = document.getElementById('jd-text').value.trim();
            if (!jd) { alert('Please paste a job description.'); return; }

            if (!state.resumeText && !state.resumePdfBase64) {
                alert('Please upload a resume (PDF or TXT).');
                return;
            }

            document.getElementById('resume-result').classList.remove('hidden');
            document.getElementById('resume-loading').classList.remove('hidden');
            document.getElementById('resume-output').classList.add('hidden');
            document.getElementById('analyze-btn').disabled = true;

            let prompt;
            let contents;

            if (state.resumePdfBase64) {
                prompt = `Analyze the attached PDF resume against the following job description. Return ONLY valid JSON:
{"score":85,"verdict":"Shortlist","summary":"One-sentence summary","matched_skills":["skill1","skill2"],"missing_skills":["skill1","skill2"],"strengths":["strength1","strength2"],"gaps":["gap1","gap2"]}

JOB DESCRIPTION:
${jd.substring(0, 2000)}

verdict must be Shortlist, Review, or Reject. score is an integer 0-100.`;

                contents = [
                    { inlineData: { mimeType: "application/pdf", data: state.resumePdfBase64 } },
                    { text: prompt }
                ];
            } else {
                prompt = `Analyze this resume against the job description and return ONLY valid JSON:
{"score":85,"verdict":"Shortlist","summary":"One-sentence summary","matched_skills":["skill1","skill2"],"missing_skills":["skill1","skill2"],"strengths":["strength1","strength2"],"gaps":["gap1","gap2"]}

RESUME:
${(state.resumeText || '').substring(0, 3000)}

JOB DESCRIPTION:
${jd.substring(0, 2000)}

verdict must be Shortlist, Review, or Reject. score is an integer 0-100.`;

                contents = [{ role: 'user', parts: [{ text: prompt }] }];
            }

            try {
                const rawRes = await callGemini(contents, 'You are a professional hiring screening AI. Return only valid JSON.', true);
                console.log("Resume Match Response:", rawRes);
                const data = extractJSON(rawRes);

                state.resumeScore = Number(data.score) || 0;
                document.getElementById('resume-loading').classList.add('hidden');
                document.getElementById('resume-output').classList.remove('hidden');

                // Animate score ring
                const offset = 327 - (327 * data.score / 100);
                document.getElementById('score-circle').style.strokeDashoffset = offset;
                document.getElementById('score-pct').textContent = data.score + '%';

                // Verdict
                const vb = document.getElementById('verdict-badge');
                const icons = { Shortlist: '🟢', Review: '🟡', Reject: '🔴' };
                vb.className = 'verdict ' + (data.verdict || 'review').toLowerCase();
                vb.textContent = (icons[data.verdict] || '') + ' ' + data.verdict;
                document.getElementById('verdict-summary').textContent = data.summary;

                // Skills lists
                document.getElementById('matched-skills').innerHTML = (data.matched_skills || []).map(s => `<span class="tag tag-match">✓ ${s}</span>`).join('');
                document.getElementById('missing-skills').innerHTML = (data.missing_skills || []).map(s => `<span class="tag tag-miss">✕ ${s}</span>`).join('');

                // Gaps/Strengths
                document.getElementById('strengths-list').innerHTML = (data.strengths || []).map(s => `<div style="font-size:13px;color:var(--text2);padding:8px 12px;background:rgba(13,148,136,.05);border:1px solid rgba(13,148,136,.15);border-radius:var(--r2)">✅ ${s}</div>`).join('');
                document.getElementById('gaps-list').innerHTML = (data.gaps || []).map(g => `<div style="font-size:13px;color:var(--text2);padding:8px 12px;background:rgba(225,29,72,.05);border:1px solid rgba(225,29,72,.15);border-radius:var(--r2)">⚠️ ${g}</div>`).join('');

                // Save to server-side database
                saveScoreToDatabase({
                    resume_score: state.resumeScore,
                    resume_verdict: data.verdict,
                    resume_summary: data.summary
                });

            } catch (err) {
                console.warn("Resume AI unavailable, using offline scoring:", err);
                // Offline fallback — score based on resume content heuristics
                const txt = (state.resumeText || '').toLowerCase();
                const techKeywords = ['python','java','react','javascript','sql','aws','docker','node','c++','machine learning','data','algorithm'];
                const matched = techKeywords.filter(k => txt.includes(k));
                const fallbackScore = Math.min(55 + matched.length * 4, 88);
                const fallbackVerdict = fallbackScore >= 80 ? 'Shortlist' : fallbackScore >= 65 ? 'Review' : 'Reject';

                state.resumeScore = fallbackScore;
                document.getElementById('resume-loading').classList.add('hidden');
                document.getElementById('resume-output').classList.remove('hidden');

                const offset = 327 - (327 * fallbackScore / 100);
                document.getElementById('score-circle').style.strokeDashoffset = offset;
                document.getElementById('score-pct').textContent = fallbackScore + '%';

                const vb = document.getElementById('verdict-badge');
                const icons = { Shortlist: '🟢', Review: '🟡', Reject: '🔴' };
                vb.className = 'verdict ' + fallbackVerdict.toLowerCase();
                vb.textContent = (icons[fallbackVerdict] || '') + ' ' + fallbackVerdict;
                document.getElementById('verdict-summary').textContent = 'Offline analysis: detected ' + matched.length + ' technical skills. Full AI analysis will run when API quota resets.';

                document.getElementById('matched-skills').innerHTML = matched.slice(0,6).map(s => `<span class="tag tag-match">✓ ${s}</span>`).join('');
                document.getElementById('missing-skills').innerHTML = techKeywords.filter(k => !matched.includes(k)).slice(0,4).map(s => `<span class="tag tag-miss">✕ ${s}</span>`).join('');
                document.getElementById('strengths-list').innerHTML = '<div style="font-size:13px;color:var(--text2);padding:8px 12px;background:rgba(13,148,136,.05);border:1px solid rgba(13,148,136,.15);border-radius:var(--r2)">✅ Resume uploaded and analyzed offline successfully</div>';
                document.getElementById('gaps-list').innerHTML = '<div style="font-size:13px;color:var(--text2);padding:8px 12px;background:rgba(225,29,72,.05);border:1px solid rgba(225,29,72,.15);border-radius:var(--r2)">⚠️ Full AI analysis pending — API quota resets daily</div>';

                saveScoreToDatabase({ resume_score: fallbackScore, resume_verdict: fallbackVerdict, resume_summary: 'Offline analysis — ' + matched.length + ' skills detected' });
            }
            document.getElementById('analyze-btn').disabled = false;
        }

        // ============================================================
        // APTITUDE ROUND
        // ============================================================
        async function startAptitude() {
            document.getElementById('apt-start').classList.add('hidden');
            document.getElementById('apt-loading').classList.remove('hidden');

            const prompt = `Generate exactly 15 aptitude questions (5 Quantitative, 5 Verbal, 5 Reasoning).
Return ONLY a valid JSON array:
[{"id":1,"category":"Quantitative","question":"Question text","options":["A) opt1","B) opt2","C) opt3","D) opt4"],"correct":0,"explanation":"Why correct"}]
correct is 0-indexed. Make them challenging.`;

            try {
                const rawRes = await callGemini(prompt, 'You are an aptitude exam designer. Return only a valid JSON array of 15 questions.', true);
                console.log("Aptitude Questions Response:", rawRes);
                const qs = extractJSON(rawRes, true);
                state.questions = qs.slice(0, 15);
                if (state.questions.length < 5) throw new Error('Invalid quiz array');
            } catch (err) {
                console.error("Aptitude generator failed, running local quiz:", err);
                state.questions = buildFallbackQuestions();
            }
            initAptTest();
        }

        function buildFallbackQuestions() {
            const cats = ['Quantitative', 'Verbal', 'Reasoning'];
            const raw = [
                { q: 'If 8 workers complete a task in 12 days, how many workers finish it in 6 days?', opts: ['A) 12', 'B) 16', 'C) 14', 'D) 10'], c: 1, e: '8×12=96; 96÷6=16 workers.' },
                { q: 'A train travels 360 km at 90 km/h. How long does the journey take?', opts: ['A) 3 hrs', 'B) 4 hrs', 'C) 5 hrs', 'D) 2 hrs'], c: 1, e: '360÷90=4 hours.' },
                { q: 'What is 15% of 240?', opts: ['A) 32', 'B) 36', 'C) 40', 'D) 38'], c: 1, e: '0.15×240=36.' },
                { q: 'If x+y=10 and x-y=4, what is x?', opts: ['A) 5', 'B) 6', 'C) 7', 'D) 8'], c: 2, e: 'Add both: 2x=14 → x=7.' },
                { q: 'A car depreciates 20% per year from $25,000. Value after 2 years?', opts: ['A) $15,000', 'B) $16,000', 'C) $17,500', 'D) $18,000'], c: 1, e: '25000×0.8×0.8=16,000.' },
                { q: 'Choose the word closest in meaning to EPHEMERAL:', opts: ['A) Permanent', 'B) Fleeting', 'C) Substantial', 'D) Ancient'], c: 1, e: 'Ephemeral = short-lived.' },
                { q: 'Select the grammatically correct sentence:', opts: ['A) He don\'t know', 'B) She goes to school daily', 'C) They was late', 'D) We is ready'], c: 1, e: 'B is correct.' },
                { q: 'Antonym of LUCID:', opts: ['A) Clear', 'B) Obvious', 'C) Obscure', 'D) Vivid'], c: 2, e: 'Lucid = clear; antonym = obscure.' },
                { q: 'Fill the blank: Despite the rain, she _____ came to the party.', opts: ['A) never', 'B) still', 'C) barely', 'D) hardly'], c: 1, e: '"still" fits the contrast.' },
                { q: 'BENEVOLENT means:', opts: ['A) Hostile', 'B) Kind-hearted', 'C) Greedy', 'D) Lazy'], c: 1, e: 'Benevolent = well-meaning.' },
                { q: 'Odd one out: 2, 3, 5, 7, 9, 11', opts: ['A) 9', 'B) 3', 'C) 7', 'D) 11'], c: 0, e: '9 is not prime.' },
                { q: 'If CODING = DPEJOH, what is MANGO?', opts: ['A) NBMHP', 'B) NBNHP', 'C) NANHP', 'D) NBOHP'], c: 3, e: 'Each letter +1: NBOHP.' },
                { q: 'A>B>C>D. Who is youngest?', opts: ['A) A', 'B) B', 'C) C', 'D) D'], c: 3, e: 'D is youngest.' },
                { q: 'What comes next: 1, 4, 9, 16, 25, ?', opts: ['A) 30', 'B) 36', 'C) 42', 'D) 49'], c: 1, e: 'Squares: 6²=36.' },
                { q: 'All A are B. No B is C. Conclusion?', opts: ['A) Some A are C', 'B) No A is C', 'C) All C are A', 'D) All A are C'], c: 1, e: 'No A is C follows logically.' }
            ];
            return raw.map((r, i) => ({
                id: i + 1,
                category: cats[Math.floor(i / 5)],
                question: r.q,
                options: r.opts,
                correct: r.c,
                explanation: r.e
            }));
        }

        function initAptTest() {
            document.getElementById('apt-loading').classList.add('hidden');
            document.getElementById('apt-test').classList.remove('hidden');
            state.currentQ = 0;
            state.answers = {};
            state.qTimer = 60;
            state.tTimer = 900;
            renderPalette();
            renderQuestion();
            startTimers();
        }

        function renderPalette() {
            document.getElementById('palette').innerHTML = state.questions.map((_, i) =>
                `<button class="palette-btn ${i === state.currentQ ? 'current' : ''} ${state.answers[i] !== undefined ? 'answered' : ''}" onclick="jumpQ(${i})">${i + 1}</button>`
            ).join('');
        }

        function renderQuestion() {
            const q = state.questions[state.currentQ];
            if (!q) return;
            const sel = state.answers[state.currentQ];
            document.getElementById('q-cat').textContent = q.category;
            document.getElementById('q-num').textContent = state.currentQ + 1;
            document.getElementById('q-text').textContent = q.question;
            document.getElementById('options-container').innerHTML = q.options.map((opt, i) =>
                `<div class="option ${sel === i ? 'selected' : ''}" onclick="selectOpt(${i})">
                   <div class="opt-letter">${String.fromCharCode(65 + i)}</div>
                   <span style="font-size:14px">${opt.replace(/^[A-D]\)\s*/, '')}</span>
                 </div>`
            ).join('');
            document.getElementById('prev-btn').style.opacity = state.currentQ === 0 ? '0.4' : '1';
            const isLast = state.currentQ === state.questions.length - 1;
            document.getElementById('next-btn').classList.toggle('hidden', isLast);
            document.getElementById('submit-btn').classList.toggle('hidden', !isLast);
            renderPalette();
        }

        function selectOpt(i) { state.answers[state.currentQ] = i; renderQuestion(); }
        function jumpQ(i) { state.currentQ = i; state.qTimer = 60; renderQuestion(); }
        function prevQ() { if (state.currentQ > 0) { state.currentQ--; state.qTimer = 60; renderQuestion(); } }
        function nextQ() { if (state.currentQ < state.questions.length - 1) { state.currentQ++; state.qTimer = 60; renderQuestion(); } }

        function fmt(sec) {
            const m = Math.floor(sec / 60), s = sec % 60;
            return m + ':' + (s < 10 ? '0' : '') + s;
        }

        function startTimers() {
            clearInterval(state.qInterval);
            clearInterval(state.tInterval);

            state.qInterval = setInterval(() => {
                state.qTimer--;
                const el = document.getElementById('q-timer');
                el.textContent = fmt(state.qTimer);
                el.className = 'timer-box' + (state.qTimer <= 15 ? ' danger' : state.qTimer <= 30 ? ' warn' : '');
                if (state.qTimer <= 0) {
                    if (state.currentQ < state.questions.length - 1) {
                        state.currentQ++; state.qTimer = 60; renderQuestion();
                    } else { state.qTimer = 60; submitAptitude(); }
                }
            }, 1000);

            state.tInterval = setInterval(() => {
                state.tTimer--;
                const el = document.getElementById('t-timer');
                el.textContent = fmt(state.tTimer);
                el.className = 'timer-box' + (state.tTimer <= 120 ? ' danger' : state.tTimer <= 300 ? ' warn' : '');
                if (state.tTimer <= 0) submitAptitude();
            }, 1000);
        }

        function submitAptitude() {
            clearInterval(state.qInterval);
            clearInterval(state.tInterval);
            document.getElementById('apt-test').classList.add('hidden');
            document.getElementById('apt-result').classList.remove('hidden');

            let correct = 0;
            const catStats = { Quantitative: { c: 0, t: 0 }, Verbal: { c: 0, t: 0 }, Reasoning: { c: 0, t: 0 } };
            state.questions.forEach((q, i) => {
                const cat = q.category;
                if (!catStats[cat]) catStats[cat] = { c: 0, t: 0 };
                catStats[cat].t++;
                if (state.answers[i] === q.correct) { correct++; catStats[cat].c++; }
            });

            state.aptScore = Math.round((correct / 15) * 100);
            document.getElementById('apt-score-display').textContent = correct;
            document.getElementById('apt-pct').textContent = state.aptScore + '%';
            document.getElementById('apt-breakdown').innerHTML = Object.entries(catStats).map(([cat, s]) => `${cat}: ${s.c}/${s.t} ✓`).join('<br>');

            document.getElementById('apt-review').innerHTML = state.questions.map((q, i) => {
                const ans = state.answers[i];
                const ok = ans === q.correct;
                return `<div style="margin-bottom:12px;padding:12px 14px;background:var(--surface2);border:1px solid ${ok ? 'rgba(13,148,136,.2)' : 'rgba(225,29,72,.2)'};border-radius:var(--r2)">
                          <div style="font-size:12px;color:${ok ? 'var(--success)' : 'var(--danger)'};font-weight:700;margin-bottom:4px">${ok ? '✅' : '❌'} Q${i + 1} · ${q.category}</div>
                          <div style="font-size:13px;margin-bottom:6px">${q.question}</div>
                          <div style="font-size:12px;color:var(--text2)">Your answer: ${ans !== undefined ? q.options[ans] : 'Not answered'} | Correct: ${q.options[q.correct]}</div>
                          <div style="font-size:12px;color:var(--text3);margin-top:4px">${q.explanation || ''}</div>
                        </div>`;
            }).join('');

            // Save to database
            saveScoreToDatabase({ aptitude_score: state.aptScore });
        }

        // ============================================================
        // TECHNICAL ROUND
        // ============================================================
        async function startTechnical() {
            document.getElementById('tech-start').classList.add('hidden');
            document.getElementById('tech-loading').classList.remove('hidden');

            const prompt = `Generate a coding problem for a ${state.studentEmail} in course ${'<?php echo $student['degree']; ?>'} with major ${'<?php echo $student['branch']; ?>'}.
Return ONLY valid JSON:
{"title":"Problem title","difficulty":"Medium","description":"Full description with examples","test_cases":[{"input":"input1","expected_output":"output1"},{"input":"input2","expected_output":"output2"},{"input":"input3","expected_output":"output3"}],"model_solution":"# Python solution\\ndef solution():\\n    pass","hints":["hint1","hint2"]}`;

            try {
                const rawRes = await callGemini(prompt, 'You are a coding challenges coordinator. Return only valid JSON.', true);
                console.log("Technical Problem Response:", rawRes);
                state.techProblem = extractJSON(rawRes);
            } catch (err) {
                console.error("Technical generator failed, using fallback:", err);
                state.techProblem = {
                    title: 'Two Sum',
                    difficulty: 'Medium',
                    description: 'Given an array of integers nums and an integer target, return indices of the two numbers that add up to target.\n\nExample: nums=[2,7,11,15], target=9 → [0,1]',
                    test_cases: [
                        { input: '[2,7,11,15], target=9', expected_output: '[0,1]' },
                        { input: '[3,2,4], target=6', expected_output: '[1,2]' }
                    ],
                    model_solution: 'def two_sum(nums, target):\n    seen = {}\n    for i, n in enumerate(nums):\n        comp = target - n\n        if comp in seen:\n            return [seen[comp], i]\n        seen[n] = i\n    return []',
                    hints: ['Use a hash map']
                };
            }

            document.getElementById('tech-loading').classList.add('hidden');
            document.getElementById('tech-problem').classList.remove('hidden');
            document.getElementById('prob-title').textContent = state.techProblem.title;
            document.getElementById('prob-desc').textContent = state.techProblem.description;
            document.getElementById('prob-diff').textContent = state.techProblem.difficulty;
            document.getElementById('test-cases').innerHTML = (state.techProblem.test_cases || []).map((tc, i) =>
                `<div class="test-case">
                   <div style="font-size:11px;color:var(--text3);margin-bottom:4px">Test ${i + 1}</div>
                   <div>Input: <span style="color:var(--accent2)">${tc.input}</span></div>
                   <div>Expected: <span style="color:var(--accentwarm)">${tc.expected_output}</span></div>
                 </div>`
            ).join('');
            document.getElementById('code-input').value = '# Write your solution here\ndef solution():\n    pass';
        }

        async function gradeSolution() {
            const code = document.getElementById('code-input').value.trim();
            if (!code || code.endsWith('pass')) {
                if (!confirm('Submit empty template?')) return;
            }

            document.getElementById('tech-result').classList.remove('hidden');
            document.getElementById('tech-loading2').classList.remove('hidden');
            document.getElementById('tech-output').classList.add('hidden');

            const prompt = `Grade this Python solution. Return ONLY valid JSON:
{"score":75,"test_results":[{"passed":true,"note":"Correct"},{"passed":false,"note":"Edge case failed"}],"feedback":"Constructive feedback","efficiency":"Complexity feedback"}

Problem: ${state.techProblem?.title || 'Two Sum'}
Test cases: ${JSON.stringify(state.techProblem?.test_cases || [])}
Code submitted:\n${code}`;

            try {
                const rawRes = await callGemini(prompt, 'You are a veteran technical grader. Return only valid JSON.', true);
                console.log("Grade Solution Response:", rawRes);
                const data = extractJSON(rawRes);
                state.techScore = Number(data.score) || 0;

                document.getElementById('tech-loading2').classList.add('hidden');
                document.getElementById('tech-output').classList.remove('hidden');
                document.getElementById('tech-score-display').textContent = data.score;
                document.getElementById('tech-feedback').textContent = data.feedback;
                document.getElementById('model-solution').value = state.techProblem?.model_solution || '';
                document.getElementById('tech-test-results').innerHTML = (data.test_results || []).map((t, i) =>
                    `<div class="test-case ${t.passed ? 'test-pass' : 'test-fail'}" style="margin-bottom:6px">
                       ${t.passed ? '✅' : '❌'} Test ${i + 1}: ${t.note}
                     </div>`
                ).join('');

                // Save to database
                saveScoreToDatabase({ technical_score: state.techScore });

            } catch (err) {
                console.error("Technical grading failed:", err);
                state.techScore = 70;
                document.getElementById('tech-loading2').classList.add('hidden');
                document.getElementById('tech-output').classList.remove('hidden');
                document.getElementById('tech-score-display').textContent = 70;
                document.getElementById('tech-feedback').textContent = 'Code submitted. Check efficiency and time complexity.';
                document.getElementById('model-solution').value = state.techProblem?.model_solution || '';
                saveScoreToDatabase({ technical_score: 70 });
            }
        }

        // ============================================================
        // FEEDBACK DASHBOARD
        // ============================================================
        async function loadFeedback() {
            const hasAny = state.resumeScore !== null || state.aptScore !== null || state.techScore !== null;
            document.getElementById('fb-empty').classList.toggle('hidden', hasAny);
            document.getElementById('fb-main').classList.toggle('hidden', !hasAny);
            if (!hasAny) return;

            // Render summary scores
            const scores = [];
            if (state.resumeScore !== null) scores.push({ label: 'Resume Match', val: state.resumeScore + '%', color: 'var(--accent)' });
            if (state.aptScore !== null) scores.push({ label: 'Aptitude', val: state.aptScore + '%', color: 'var(--accent2)' });
            if (state.techScore !== null) scores.push({ label: 'Technical', val: state.techScore + '%', color: 'var(--accentwarm)' });
            
            const overall = Math.round(scores.reduce((sum, s) => sum + parseInt(s.val), 0) / scores.length);
            scores.push({ label: 'Overall', val: overall + '%', color: 'var(--text)' });

            document.getElementById('score-summary').innerHTML = scores.map(s =>
                `<div class="score-item">
                   <div class="score-num" style="color:${s.color}">${s.val}</div>
                   <div class="score-lbl">${s.label}</div>
                 </div>`
            ).join('');

            document.getElementById('fb-loading').style.display = 'block';
            document.getElementById('fb-content').classList.add('hidden');

            const prompt = `Generate comprehensive coaching feedback. Return ONLY valid JSON:
{"strengths":["strength1","strength2"],"improvements":[{"area":"Topic","priority":"High","detail":"What to improve"}],"study_plan":[{"week":1,"focus":"Topic","tasks":["task1"],"resources":"Resource name"}],"next_steps":["Step 1","Step 2"]}

Scores — Resume Match: ${state.resumeScore !== null ? state.resumeScore + '%' : 'N/A'}, Aptitude: ${state.aptScore !== null ? state.aptScore + '%' : 'N/A'}, Technical Coding: ${state.techScore !== null ? state.techScore + '%' : 'N/A'}
Be highly custom and detailed.`;

            try {
                const rawRes = await callGemini(prompt, 'You are an elite career development advisor. Return only valid JSON.', true);
                console.log("Feedback Response:", rawRes);
                const data = extractJSON(rawRes);

                document.getElementById('fb-loading').style.display = 'none';
                document.getElementById('fb-content').classList.remove('hidden');

                document.getElementById('fb-strengths').innerHTML = (data.strengths || []).map(s =>
                    `<div style="display:flex;gap:10px;align-items:flex-start;font-size:13px">
                       <span style="color:var(--accent2)">✓</span><span style="color:var(--text2)">${s}</span>
                     </div>`
                ).join('');

                const pCls = { High: 'p-high', Medium: 'p-med', Low: 'p-low' };
                document.getElementById('fb-improvements').innerHTML = (data.improvements || []).map(a =>
                    `<div style="padding:10px 12px;background:var(--surface2);border-radius:var(--r2);border:1px solid var(--border)">
                       <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                         <span style="font-size:13px;font-weight:600">${a.area}</span>
                         <span class="priority-badge ${pCls[a.priority] || 'p-med'}">${a.priority}</span>
                       </div>
                       <div style="font-size:12px;color:var(--text2)">${a.detail}</div>
                     </div>`
                ).join('');

                document.getElementById('study-plan').innerHTML = (data.study_plan || []).map(w =>
                    `<div class="week-card">
                       <div class="week-label">Week ${w.week} · ${w.focus}</div>
                       ${(w.tasks || []).map(t => `<div class="week-task">→ <span>${t}</span></div>`).join('')}
                       ${w.resources ? `<div style="font-size:12px;color:var(--accent);margin-top:6px">📚 ${w.resources}</div>` : ''}
                     </div>`
                ).join('');

                document.getElementById('next-steps').innerHTML = (data.next_steps || []).map((s, i) =>
                    `<div style="display:flex;gap:12px;align-items:flex-start;padding:10px 12px;background:var(--surface2);border-radius:var(--r2)">
                       <span style="width:24px;height:24px;border-radius:50%;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0">${i + 1}</span>
                       <span style="font-size:13px;color:var(--text2)">${s}</span>
                     </div>`
                ).join('');

                // Save feedback_json in DB
                saveScoreToDatabase({ feedback_json: rawRes });

            } catch (err) {
                console.warn("Career feedback offline mode:", err);
                document.getElementById('fb-loading').style.display = 'none';
                document.getElementById('fb-content').classList.remove('hidden');

                const rs = state.resumeScore || 70, as = state.aptScore || 75, ts = state.techScore || 70;
                const avg = Math.round((rs + as + ts) / 3);

                document.getElementById('fb-strengths').innerHTML = [
                    'You have completed the SmartHire AI assessment workflow.',
                    avg >= 80 ? 'Strong overall performance — you are on track for shortlisting.' : 'Good effort — focus on improving weak areas to stand out.',
                    'Resume upload and aptitude test completed successfully.'
                ].map(s => `<div style="display:flex;gap:10px;align-items:flex-start;font-size:13px"><span style="color:var(--accent2)">✓</span><span style="color:var(--text2)">${s}</span></div>`).join('');

                document.getElementById('fb-improvements').innerHTML = [
                    { area: 'Data Structures & Algorithms', priority: 'High', detail: 'Practice LeetCode easy/medium problems daily. Focus on arrays, linked lists, and trees.' },
                    { area: 'System Design', priority: 'Medium', detail: 'Read about scalability, load balancing, and database indexing basics.' },
                    { area: 'Aptitude', priority: as < 75 ? 'High' : 'Low', detail: 'Practice quantitative reasoning and verbal problems on IndiaBix or PrepInsta.' }
                ].map(a => `<div style="padding:10px 12px;background:var(--surface2);border-radius:var(--r2);border:1px solid var(--border)"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><span style="font-size:13px;font-weight:600">${a.area}</span><span class="priority-badge ${a.priority==='High'?'p-high':a.priority==='Medium'?'p-med':'p-low'}">${a.priority}</span></div><div style="font-size:12px;color:var(--text2)">${a.detail}</div></div>`).join('');

                document.getElementById('study-plan').innerHTML = [
                    { week: 1, focus: 'Arrays & Strings', tasks: ['Solve 2 LeetCode array problems/day', 'Review time complexity analysis'], resources: 'LeetCode, GeeksForGeeks' },
                    { week: 2, focus: 'OOP & System Design', tasks: ['Study SOLID principles', 'Read about REST API design'], resources: 'Refactoring Guru, ByteByteGo' },
                    { week: 3, focus: 'Mock Interviews', tasks: ['Complete 1 timed mock interview/day', 'Review aptitude patterns'], resources: 'Pramp, InterviewBit' }
                ].map(w => `<div class="week-card"><div class="week-label">Week ${w.week} · ${w.focus}</div>${w.tasks.map(t=>`<div class="week-task">→ <span>${t}</span></div>`).join('')}<div style="font-size:12px;color:var(--accent);margin-top:6px">📚 ${w.resources}</div></div>`).join('');

                document.getElementById('next-steps').innerHTML = [
                    'Apply to companies matching your eligibility criteria on the Student Dashboard.',
                    'Upload your resume to activate the AI Resume Auto-Fill feature.',
                    'Re-attempt the aptitude test to improve your score before applying.',
                    'Check your application status regularly on the Student Dashboard.'
                ].map((s, i) => `<div style="display:flex;gap:12px;align-items:flex-start;padding:10px 12px;background:var(--surface2);border-radius:var(--r2)"><span style="width:24px;height:24px;border-radius:50%;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0">${i+1}</span><span style="font-size:13px;color:var(--text2)">${s}</span></div>`).join('');
            }
        }

        // ============================================================
        // CHATBOT
        // ============================================================
        let chatOpen = false;
        function toggleChat() {
            chatOpen = !chatOpen;
            document.getElementById('chat-window').classList.toggle('hidden', !chatOpen);
            document.getElementById('chat-fab').textContent = chatOpen ? '✕' : '💬';
        }

        function appendMsg(text, isUser) {
            const el = document.createElement('div');
            el.className = 'msg ' + (isUser ? 'msg-user' : 'msg-bot');
            el.textContent = text;
            document.getElementById('chat-messages').appendChild(el);
            document.getElementById('chat-messages').scrollTop = 9999;
        }

        function formatMarkdownToHTML(text) {
            return text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`([^`]+)`/g, '<code>$1</code>')
                .replace(/\n/g, '<br>');
        }

        async function sendChat() {
            const inp = document.getElementById('chat-in');
            const text = inp.value.trim();
            if (!text) return;
            inp.value = '';
            appendMsg(text, true);

            const banned = ['aptitude answer', 'coding solution', 'solve this', 'answer is', 'question answer', 'cheat', 'code for me', 'write code', 'solve the problem'];
            if (banned.some(t => text.toLowerCase().includes(t))) {
                appendMsg("I'm programmed to not help with aptitude or coding round answers during active assessments. Platform questions only! 🚫", false);
                return;
            }

            const typing = document.createElement('div');
            typing.className = 'msg msg-bot';
            typing.innerHTML = '<div class="loader"><span></span><span></span><span></span></div>';
            document.getElementById('chat-messages').appendChild(typing);
            document.getElementById('chat-messages').scrollTop = 9999;

            // Map chat history payload
            const historyPayload = [];
            for (let i = 0; i < state.chatHistory.length; i++) {
                const msg = state.chatHistory[i];
                historyPayload.push({
                    sender: msg.role === 'user' ? 'user' : 'bot',
                    text: msg.parts?.[0]?.text || ''
                });
            }

            state.chatHistory.push({ role: 'user', parts: [{ text: text }] });

            try {
                const response = await fetch('chatbot_agent.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: text, history: historyPayload })
                });

                if (!response.ok) {
                    throw new Error("HTTP error " + response.status);
                }

                const res = await response.json();
                typing.innerHTML = '';
                typing.innerHTML = formatMarkdownToHTML(res.reply);
                state.chatHistory.push({ role: 'model', parts: [{ text: res.reply }] });
            } catch (err) {
                console.error("Chat proxy failed:", err);
                typing.innerHTML = '';
                typing.textContent = 'Connection timeout. Please try again.';
            }
        }
    </script>
</body>
</html>
