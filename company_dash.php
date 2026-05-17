<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - SmartHire AI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="CSS/style1.css">
    
    <style>
        body {
            background-color: #F8FAFC !important;
            padding-top: 80px !important;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(12px) !important;
            border-bottom: 1px solid #E2E8F0 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02) !important;
            padding: 10px 0 !important;
        }
        
        .nav-logo-container {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
        }
        
        .nav-logo-icon {
            background: #0D9488;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        
        .nav-logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: #0F172A !important;
        }
        
        .nav-logo-badge {
            background: #E0F2F1;
            color: #0D9488;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 20px;
            margin-left: 4px;
            vertical-align: middle;
        }

        .navbar-nav-custom {
            margin-top: 6px !important;
        }

        .navbar-nav-custom li a {
            color: #475569 !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            transition: all 0.2s !important;
        }

        .navbar-nav-custom li a:hover {
            color: #0F172A !important;
            background: #F1F5F9 !important;
        }

        .dashboard-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .dashboard-header h1 {
            font-size: 28px;
            margin: 0;
            color: #0F172A;
        }

        .dashboard-header p {
            color: #64748B;
            margin: 4px 0 0 0;
        }

        .profile-avatar-wrapper {
            text-align: center;
            margin-bottom: 24px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #E0F2F1;
            color: #0D9488;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 12px;
            border: 4px solid #E2E8F0;
        }

        .profile-name {
            font-size: 18px;
            font-weight: 700;
            color: #0F172A;
            margin: 0;
        }

        .profile-email {
            font-size: 13px;
            color: #64748B;
            margin-top: 4px;
        }

        .student-row {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .student-row:hover {
            background: #E0F2F1 !important;
        }

        .student-row.active-student {
            background: #E0F2F1 !important;
            border-left: 4px solid #0D9488 !important;
        }

        /* Create Vacancy button customizations */
        .btn-create-vacancy {
            background: #0D9488 !important;
            color: white !important;
            width: 100%;
            margin-top: 15px;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.2) !important;
        }

        .btn-create-vacancy:hover {
            background: #0b7a70 !important;
        }

        .status-select {
            padding: 4px 8px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
            margin-bottom: 0 !important;
            width: 90px !important;
            display: inline-block !important;
            height: auto !important;
        }

        .btn-update-status {
            padding: 4px 10px !important;
            font-size: 11px !important;
            border-radius: 6px !important;
            background: #4F46E5 !important;
        }

        .btn-delete-vacancy {
            padding: 2px 8px !important;
            font-size: 11px !important;
            background: #E11D48 !important;
            color: white !important;
            border-radius: 4px !important;
            box-shadow: none !important;
        }

        .btn-delete-vacancy:hover {
            background: #b91c1c !important;
            box-shadow: none !important;
        }

        /* AI Recruiter Chatbot Drawer Styles */
        .ai-chat-fab {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4F46E5, #0D9488);
            color: white;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            z-index: 9999;
            transition: all 0.3s ease;
        }
        .ai-chat-fab:hover {
            transform: scale(1.08) rotate(5deg);
            box-shadow: 0 6px 24px rgba(79, 70, 229, 0.5);
        }
        .ai-chat-drawer {
            position: fixed;
            top: 0;
            right: -380px;
            width: 380px;
            height: 100%;
            background: white;
            box-shadow: -4px 0 30px rgba(15, 23, 42, 0.15);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            transition: right 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            font-family: inherit;
        }
        .ai-chat-drawer.open {
            right: 0;
        }
        .ai-chat-header {
            background: linear-gradient(135deg, #4F46E5, #0F172A);
            color: white;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .ai-chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: #F8FAFC;
            display: flex;
            flex-direction: column;
        }
        .ai-chat-footer {
            padding: 10px 15px;
            border-top: 1px solid #E2E8F0;
            background: white;
            display: flex;
            gap: 6px;
        }
        .ai-msg {
            margin-bottom: 10px;
            max-width: 85%;
            padding: 8px 12px;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.5;
            word-wrap: break-word;
        }
        .ai-msg.user {
            background: #4F46E5;
            color: white;
            align-self: flex-end;
            margin-left: auto;
            border-bottom-right-radius: 2px;
        }
        .ai-msg.bot {
            background: white;
            color: #0F172A;
            border: 1px solid #E2E8F0;
            align-self: flex-start;
            border-bottom-left-radius: 2px;
        }
        .ai-chat-loader span {
            display: inline-block;
            width: 6px;
            height: 6px;
            background: #4F46E5;
            border-radius: 50%;
            margin-right: 3px;
            animation: bounce 1.4s infinite ease-in-out both;
        }
        .ai-chat-loader span:nth-child(1) { animation-delay: -0.32s; }
        .ai-chat-loader span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1.0); }
        }
    </style>
    
    <script>
        function trclick(s_mail, job_id, object) {
            // Highlight selected student row
            document.querySelectorAll('.student-row').forEach(row => {
                row.classList.remove('active-student');
            });
            if (object) {
                object.classList.add('active-student');
            }

            if (s_mail == "") {
                return;
            } else { 
                if (window.XMLHttpRequest) {
                    xmlhttp1 = new XMLHttpRequest();
                    xmlhttp2 = new XMLHttpRequest();
                } else {
                    xmlhttp1 = new ActiveXObject("Microsoft.XMLHTTP");
                    xmlhttp2 = new ActiveXObject("Microsoft.XMLHTTP");
                }
                
                xmlhttp1.onreadystatechange = function() {
                    if (xmlhttp1.readyState == 4 && xmlhttp1.status == 200) {
                        document.getElementById("display").innerHTML = xmlhttp1.responseText;
                    }
                };
                
                xmlhttp2.onreadystatechange = function() {
                    if (xmlhttp2.readyState == 4 && xmlhttp2.status == 200) {
                        document.getElementById("dispjob").innerHTML = xmlhttp2.responseText;
                    }
                };
                
                xmlhttp1.open("GET", "getstudent.php?email=" + s_mail + "&job_id=" + job_id, true);
                xmlhttp2.open("GET", "getjobdetails.php?job_id=" + job_id, true);
                xmlhttp1.send();
                xmlhttp2.send();
            }
        }
        
        async function generateInterviewQuestions() {
            const role = document.getElementById('ai-role').value;
            const skills = document.getElementById('ai-skills').value;
            const diff = document.getElementById('ai-diff').value;
            
            const loading = document.getElementById('ai-questions-loading');
            const results = document.getElementById('ai-questions-results');
            
            loading.style.display = 'block';
            results.style.display = 'none';
            
            try {
                const response = await fetch(`generate_questions.php?role=${encodeURIComponent(role)}&skills=${encodeURIComponent(skills)}&difficulty=${encodeURIComponent(diff)}`);
                if (!response.ok) {
                    throw new Error("HTTP error " + response.status);
                }
                const res = await response.json();
                if (!res.success) {
                    throw new Error(res.error || "Generation failed.");
                }
                
                populateQuestionTab('tab-tech', res.data.technical);
                populateQuestionTab('tab-apt', res.data.aptitude);
                populateQuestionTab('tab-hr', res.data.hr);
                
                loading.style.display = 'none';
                results.style.display = 'block';
                
            } catch (err) {
                console.error("AI question generator failed:", err);
                loading.style.display = 'none';
                alert("AI Interview Generator Error: " + err.message);
            }
        }
        
        function populateQuestionTab(tabId, questions) {
            const tab = document.getElementById(tabId);
            if (!questions || questions.length === 0) {
                tab.innerHTML = `<div style="color:#94A3B8; font-style:italic;">No questions generated.</div>`;
                return;
            }
            
            let html = '<ol style="padding-left:15px; margin:0;">';
            questions.forEach((q, idx) => {
                html += `<li style="margin-bottom:12px;">
                    <strong style="color:#0F172A; display:block;">Q: ${escapeHtml(q.q)}</strong>
                    <span style="color:#475569; display:block; margin-top:4px; font-size:11px; line-height:1.4;">A: ${escapeHtml(q.a)}</span>
                </li>`;
            });
            html += '</ol>';
            tab.innerHTML = html;
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        
        function copyQuestionsToClipboard() {
            const techText = getTabTextContent('tab-tech', 'TECHNICAL QUESTIONS');
            const aptText = getTabTextContent('tab-apt', 'APTITUDE QUESTIONS');
            const hrText = getTabTextContent('tab-hr', 'HR QUESTIONS');
            
            const fullText = `=== SMART HIRE AI GENERATED QUESTIONS ===\n\n${techText}\n\n${aptText}\n\n${hrText}`;
            
            navigator.clipboard.writeText(fullText).then(() => {
                alert("📋 Interview questions copied to clipboard!");
            }).catch(err => {
                console.error("Copy failed:", err);
                alert("Failed to copy text automatically.");
            });
        }
        
        function getTabTextContent(tabId, header) {
            const tab = document.getElementById(tabId);
            let text = `=== ${header} ===\n`;
            const items = tab.getElementsByTagName('li');
            if (items.length === 0) return text + "None\n";
            
            for (let i = 0; i < items.length; i++) {
                const q = items[i].querySelector('strong').innerText;
                const a = items[i].querySelector('span').innerText;
                text += `${i+1}. ${q}\n   ${a}\n\n`;
            }
            return text;
        }
    </script>
</head>
<body>

    <!-- Header navigation -->
    <nav class="navbar navbar-fixed-top navbar-custom">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="nav-logo-container" href="#">
                    <div class="nav-logo-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <span class="nav-logo-text">SmartHire<span class="nav-logo-badge">AI</span></span>
                </a>
            </div>
            <ul class="nav navbar-nav navbar-right navbar-nav-custom">
                <li><a href="index.html"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="delete_company.php"><i class="fa-regular fa-trash-can"></i> Delete Account</a></li>
                <li><a href="index.html"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Workspace Container -->
    <div id="dash">
        
        <div class="dashboard-header">
            <div>
                <h1>Company Dashboard</h1>
                <p>Manage candidate applications, view AI scores, and post job vacancies.</p>
            </div>
        </div>

        <div class="row">
            
            <!-- Left Grid: Company Profile & Vacancies -->
            <div class="col-md-3">
                
                <!-- Profile details -->
                <div class="well" style="margin-bottom: 20px;">
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar">
                            <i class="fa-regular fa-building"></i>
                        </div>
                        <?php
                        require_once 'config.php';
                        $conn = getDBConnection();
                        $sql = "SELECT * FROM companys WHERE email=\"" . $_SESSION['email'] . "\"";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $_SESSION['name'] = $row['name'];
                        ?>
                        <h3 class="profile-name"><?php echo $row['name']; ?></h3>
                        <div class="profile-email"><?php echo $row['email']; ?></div>
                    </div>
                    
                    <div class="table-responsive" style="box-shadow:none !important;">
                        <table class="table" style="border:none !important;">
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-size:11px;">Location</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-weight:600; text-align:right; color:#0F172A; font-size:13px;"><?php echo $row['location']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-size:11px;">Contact</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-weight:600; text-align:right; color:#0F172A; font-size:13px;"><?php echo $row['phone']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-size:11px;">C.E.O</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-weight:600; text-align:right; color:#0F172A; font-size:13px;"><?php echo $row['ceo']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-size:11px;">C.T.O</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:8px 0 !important; font-weight:600; text-align:right; color:#0F172A; font-size:13px;"><?php echo $row['cto']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; padding:8px 0 !important; font-size:11px;">H.R.</th>
                                <td style="padding:8px 0 !important; font-weight:600; text-align:right; color:#0F172A; font-size:13px;"><?php echo $row['hr']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Vacancy list -->
                <div class="well">
                    <h3 style="font-size: 16px; margin: 0 0 16px 0; color:#0F172A;"><i class="fa-solid fa-briefcase" style="color:#0D9488; margin-right:4px;"></i> Organization Jobs</h3>
                    
                    <?php
                    $sql_jobs = "SELECT * FROM vacancy WHERE company_name = '" . $_SESSION['name'] . "'";
                    $res_jobs = $conn->query($sql_jobs);
                    
                    if ($res_jobs->num_rows == 0) {
                        echo "<div style='text-align:center; color:#94A3B8; font-size:12px; padding:10px;'>No active vacancies</div>";
                    } else {
                        echo "<div class='table-responsive' style='box-shadow:none !important; border:1px solid #E2E8F0 !important;'>";
                        echo "  <table class='table'>";
                        echo "    <thead>";
                        echo "      <tr>";
                        echo "        <th style='font-size:10px;'>Title</th>";
                        echo "        <th style='font-size:10px;'>Salary</th>";
                        echo "        <th style='font-size:10px; text-align:center;'>Action</th>";
                        echo "      </tr>";
                        echo "    </thead>";
                        echo "    <tbody>";
                        
                        while ($row_job = $res_jobs->fetch_assoc()) {
                            echo "      <form action='deleteVacancy.php' method='POST'>";
                            echo "        <tr>";
                            echo "          <td style='font-weight:600; font-size:12px; color:#0F172A;'>" . $row_job['job_title'] . "</td>";
                            echo "          <td style='font-size:11px;'>" . $row_job['salary'] . " LPA</td>";
                            echo "          <td style='text-align:center;'>";
                            echo "            <input type='hidden' name='job_id' value='" . $row_job['job_id'] . "'>";
                            echo "            <button type='submit' class='btn-delete-vacancy'><i class='fa-regular fa-trash-can'></i></button>";
                            echo "          </td>";
                            echo "        </tr>";
                            echo "      </form>";
                        }
                        
                        echo "    </tbody>";
                        echo "  </table>";
                        echo "</div>";
                    }
                    ?>
                    
                    <a href="vacancy.php" class="btn btn-create-vacancy">
                        <i class="fa-solid fa-plus"></i> Create Vacancy
                    </a>
                </div>

            </div>

            <!-- Middle Grid: Dynamic Student details & AI evaluations -->
            <div class="col-md-5">
                
                <!-- AI Interview Copilot Card -->
                <div class="well" style="margin-bottom: 20px; border: 1px dashed #C7D2FE; background: #FAF9FF; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h3 style="font-size: 16px; margin: 0 0 8px 0; color: #4F46E5; display: flex; align-items: center; gap: 8px; font-weight:700;">
                        <i class="fa-solid fa-robot"></i> AI Interview Copilot
                    </h3>
                    <p style="font-size: 11px; color:#64748B; margin-bottom: 12px; line-height: 1.4;">
                        Instantly generate custom role-specific Technical, Aptitude, and HR screening questions.
                    </p>
                    
                    <div class="row" style="margin-bottom: 10px;">
                        <div class="col-xs-4" style="padding-right: 5px;">
                            <label style="font-size:10px; color:#475569; display:block; margin-bottom:3px; font-weight:700;">Target Role</label>
                            <input type="text" id="ai-role" class="form-control input-sm" value="Software Developer" style="border-radius:6px; font-size:11px; height:28px; padding:4px 8px;">
                        </div>
                        <div class="col-xs-5" style="padding-left: 5px; padding-right: 5px;">
                            <label style="font-size:10px; color:#475569; display:block; margin-bottom:3px; font-weight:700;">Core Skills</label>
                            <input type="text" id="ai-skills" class="form-control input-sm" value="PHP, React, MySQL" style="border-radius:6px; font-size:11px; height:28px; padding:4px 8px;">
                        </div>
                        <div class="col-xs-3" style="padding-left: 5px;">
                            <label style="font-size:10px; color:#475569; display:block; margin-bottom:3px; font-weight:700;">Difficulty</label>
                            <select id="ai-diff" class="form-control input-sm" style="border-radius:6px; font-size:11px; height:28px; padding:2px 6px;">
                                <option value="Easy">Easy</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="Hard">Hard</option>
                            </select>
                        </div>
                    </div>
                    
                    <button class="btn" style="background: linear-gradient(135deg, #4F46E5, #0D9488); color:white; font-weight:700; border-radius:6px; border:none; padding:6px 12px; width:100%; font-size:11px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15); transition:all 0.2s;"
                            onclick="generateInterviewQuestions()">
                        <i class="fa-solid fa-gears" style="margin-right:4px;"></i> Generate Screening Questions
                    </button>
                    
                    <div id="ai-questions-loading" style="display:none; text-align:center; padding:15px 0;">
                        <span class="spinner-border" style="width:16px; height:16px; border:2px solid #4F46E5; border-top-color:transparent; border-radius:50%; display:inline-block; animation:spin 1s linear infinite; margin-bottom:6px;"></span>
                        <div style="font-size:10px; color:#64748B;">Gemini is writing custom interview questions...</div>
                    </div>
                    
                    <div id="ai-questions-results" style="display:none; margin-top:15px;">
                        <ul class="nav nav-tabs" style="margin-bottom: 10px; border-bottom: 1px solid #E2E8F0;">
                            <li class="active"><a href="#tab-tech" data-toggle="tab" style="font-size:10px; font-weight:700; padding:4px 8px;">Technical</a></li>
                            <li><a href="#tab-apt" data-toggle="tab" style="font-size:10px; font-weight:700; padding:4px 8px;">Aptitude</a></li>
                            <li><a href="#tab-hr" data-toggle="tab" style="font-size:10px; font-weight:700; padding:4px 8px;">HR / Behavioral</a></li>
                        </ul>
                        
                        <div class="tab-content" style="background:#FFF; border:1px solid #E2E8F0; border-top:none; border-radius:0 0 6px 6px; padding:10px; max-height:200px; overflow-y:auto; font-size:11px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                            <div class="tab-pane active" id="tab-tech"></div>
                            <div class="tab-pane" id="tab-apt"></div>
                            <div class="tab-pane" id="tab-hr"></div>
                        </div>
                        
                        <button class="btn btn-default btn-xs" style="margin-top:8px; float:right; border-radius:4px; font-weight:600; color:#475569; font-size:10px;" onclick="copyQuestionsToClipboard()">
                            <i class="fa-regular fa-copy"></i> Copy to Clipboard
                        </button>
                        <div style="clear:both;"></div>
                    </div>
                </div>
                
                <div class="well">
                    <h3 style="font-size: 18px; margin: 0 0 16px 0; color: #4F46E5; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-user-tie"></i> Candidate Evaluation Details
                    </h3>
                    
                    <div id="display">
                        <div style="text-align:center; padding:50px; color:#94A3B8;">
                            <i class="fa-solid fa-user-graduate" style="font-size: 44px; margin-bottom: 12px; display:block;"></i>
                            Select a candidate from the applied list to view profile, academic background, and screening scorecards
                        </div>
                    </div>
                    
                    <div id="dispjob" style="margin-top: 20px;"></div>
                </div>
            </div>

            <!-- Right Grid: List of applied candidates with status buttons -->
            <div class="col-md-4">
                <div class="well">
                    <h2 style="font-size: 20px; margin: 0 0 8px 0; color:#0F172A;"><i class="fa-solid fa-users" style="color:#0D9488; margin-right:4px;"></i> Applied Candidates</h2>
                    <p style="font-size: 12px; color:#64748B; margin-bottom: 20px;">Click candidate row to load screening dashboard</p>
                    
                    <div id="sapp">
                    <?php
                    $sql_app = "SELECT * FROM applications WHERE c_mail='" . $_SESSION['email'] . "'";
                    $res_app = $conn->query($sql_app);
                    
                    if ($res_app->num_rows == 0) {
                        echo "<div style='text-align:center; color:#94A3B8; font-size:13px; padding:30px;'>No student applications yet.</div>";
                    } else {
                        $apps_list = [];
                        while ($row_app = $res_app->fetch_assoc()) {
                            $s_mail = $row_app['s_mail'];
                            $job_id = $row_app['job_id'];
                            
                            $sql_stud = "SELECT * FROM students WHERE email='" . $s_mail . "'";
                            $res_stud = $conn->query($sql_stud);
                            $row_stud = $res_stud ? $res_stud->fetch_assoc() : null;
                            
                            $sql_eval = "SELECT feedback_json, resume_score FROM ai_evaluations WHERE email='" . $s_mail . "'";
                            $res_eval = $conn->query($sql_eval);
                            $student_skills = [];
                            $resume_score = null;
                            if ($res_eval && $res_eval->num_rows > 0) {
                                $eval_row = $res_eval->fetch_assoc();
                                $resume_score = $eval_row['resume_score'];
                                $feedback = json_decode($eval_row['feedback_json'], true);
                                if (isset($feedback['skills']) && is_array($feedback['skills'])) {
                                    $student_skills = $feedback['skills'];
                                }
                            }
                            
                            if (empty($student_skills) && $row_stud) {
                                $branch = strtoupper($row_stud['branch']);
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
                            
                            $sql_vac = "SELECT * FROM vacancy WHERE job_id = " . $job_id;
                            $res_vac = $conn->query($sql_vac);
                            $row_vac = $res_vac ? $res_vac->fetch_assoc() : null;
                            
                            $match_score = 0;
                            if ($row_stud && $row_vac) {
                                $job_title = strtolower($row_vac['job_title']);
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
                                
                                $matched_skills = array_intersect(
                                    array_map('strtolower', $student_skills), 
                                    array_map('strtolower', $required_skills)
                                );
                                
                                $skill_score = 0;
                                if (count($required_skills) > 0) {
                                    $skill_score = (count($matched_skills) / count($required_skills)) * 70;
                                }
                                
                                $academic_score = 0;
                                $student_cpi = floatval($row_stud['cpi']);
                                $vacancy_cpi = floatval($row_vac['cpi_e']);
                                if ($student_cpi >= $vacancy_cpi) {
                                    $academic_score += 10;
                                    if ($student_cpi >= $vacancy_cpi + 0.5) $academic_score += 5;
                                }
                                if (strtolower($row_stud['degree']) === strtolower($row_vac['degree_e'])) {
                                    $academic_score += 10;
                                }
                                if (floatval($row_stud['12p']) >= floatval($row_vac['12p_e']) && floatval($row_stud['10p']) >= floatval($row_vac['10p_e'])) {
                                    $academic_score += 5;
                                }
                                $match_score = min(round($skill_score + $academic_score), 100);
                            } else {
                                $match_score = ($resume_score !== null) ? $resume_score : 50;
                            }
                            
                            $apps_list[] = [
                                "row" => $row_app,
                                "student" => $row_stud,
                                "match_score" => $match_score
                            ];
                        }
                        
                        usort($apps_list, function($a, $b) {
                            return $b['match_score'] <=> $a['match_score'];
                        });
                        
                        echo "<div class='table-responsive'>";
                        echo "  <table class='table table-hover'>";
                        echo "    <thead>";
                        echo "      <tr>";
                        echo "        <th style='font-size:11px;'>Rank</th>";
                        echo "        <th style='font-size:11px;'>Name</th>";
                        echo "        <th style='font-size:11px;'>Job ID</th>";
                        echo "        <th style='font-size:11px;'>Match AI</th>";
                        echo "        <th style='font-size:11px;'>Resume</th>";
                        echo "        <th style='font-size:11px; text-align:center;'>Status Action</th>";
                        echo "      </tr>";

                        echo "    </thead>";
                        echo "    <tbody>";
                        
                        $rank = 1;
                        foreach ($apps_list as $app_item) {
                            $row_app = $app_item['row'];
                            $row_stud = $app_item['student'];
                            $match_score = $app_item['match_score'];
                            
                            $badge_color = '#64748B';
                            if ($match_score >= 85) {
                                $badge_color = '#0D9488';
                            } else if ($match_score >= 70) {
                                $badge_color = '#4F46E5';
                            } else if ($match_score >= 50) {
                                $badge_color = '#D97706';
                            } else {
                                $badge_color = '#E11D48';
                            }
                            
                            echo "      <form action='updateStatus.php' method='POST'>";
                            echo "        <tr class='student-row clist-row' onclick=\"trclick('" . $row_app['s_mail'] . "','" . $row_app['job_id'] . "', this)\" style='cursor:pointer;'>";
                            echo "          <td style='font-weight:700; font-size:12px; color:#64748B; padding:10px 8px !important;'>#" . $rank++ . "</td>";
                            echo "          <td style='font-weight:600; color:#0F172A; font-size:13px; padding:10px 8px !important;'>" . $row_stud['name'] . "</td>";
                            echo "          <td style='font-size:12px; font-weight:600; color:#475569; padding:10px 8px !important;'>Job #" . $row_app['job_id'] . "</td>";
                            echo "          <td style='padding:10px 8px !important;'><span class='badge' style='background-color:" . $badge_color . "; font-size:10px; font-weight:700; padding:3px 6px; border-radius:10px;'>" . $match_score . "% Match</span></td>";
                            echo "          <td style='padding:10px 8px !important;'>";
                            $rpath = $row_app['resume_path'] ?? null;
                            if ($rpath && file_exists(__DIR__ . '/' . $rpath)) {
                                echo "<a href='" . htmlspecialchars($rpath) . "' target='_blank' style='font-size:11px; background:#EEF2FF; color:#4F46E5; padding:3px 8px; border-radius:20px; font-weight:600; text-decoration:none; white-space:nowrap;'>📄 View CV</a>";
                            } else if ($rpath) {
                                echo "<a href='" . htmlspecialchars($rpath) . "' target='_blank' style='font-size:11px; background:#EEF2FF; color:#4F46E5; padding:3px 8px; border-radius:20px; font-weight:600; text-decoration:none; white-space:nowrap;'>📄 View CV</a>";
                            } else {
                                echo "<span style='font-size:10px; color:#94A3B8;'>Not uploaded</span>";
                            }
                            echo "          </td>";
                            echo "          <td style='text-align:center; vertical-align:middle; padding:10px 8px !important;'>";
                            echo "            <input type='hidden' name='app_id' value='" . $row_app['app_id'] . "'>";
                            echo "            <select name='status' class='status-select' style='font-size:11px; padding:2px; border-radius:4px;'>";
                            
                            if ($row_app['status'] == 0) {
                                echo "              <option value='0' selected>Pending</option>";
                                echo "              <option value='1'>Accept</option>";
                                echo "              <option value='-1'>Reject</option>";
                            } elseif ($row_app['status'] == 1) {
                                echo "              <option value='1' selected>Accepted</option>";
                                echo "              <option value='0'>Pending</option>";
                                echo "              <option value='-1'>Reject</option>";
                            } else {
                                echo "              <option value='-1' selected>Rejected</option>";
                                echo "              <option value='0'>Pending</option>";
                                echo "              <option value='1'>Accept</option>";
                            }
                            
                            echo "            </select>";
                            echo "            <button type='submit' class='btn-update-status' style='font-size:10px; padding:2px 6px;'>Update</button>";
                            echo "          </td>";
                            echo "        </tr>";
                            echo "      </form>";
                        }
                        
                        echo "    </tbody>";
                        echo "  </table>";
                        echo "</div>";
                    }
                    $conn->close();
                    ?>
                    </div>
                </div>
            </div>

        </div>
        
    </div>

    <!-- Bottom Footer Layout -->
    <footer>
        <nav class="navbar navbar-default" id="bottom-nav">
            <div class="container-fluid">
                <div id="col1">
                    <ul id="blist1">
                        <li><a href='#'>About Us</a></li>
                        <li><a href='#'>FAQs</a></li>
                        <li><a href='#'>Contact Us</a></li>
                    </ul>
                </div>
                
                <div id="col2">
                    <ul id="blist1">
                        <li><a href='#'>Privacy Policy</a></li>
                        <li><a href='#'>Legal</a></li>
                        <li><a href='#'>Work With Us</a></li>
                    </ul>
                </div>
                
                <div id="col3">
                    <ul id="blist3">
                        <li><i class="fa-brands fa-facebook fa-2x"></i></li>
                        <li><i class="fa-brands fa-twitter fa-2x"></i></li>
                        <li><i class="fa-brands fa-instagram fa-2x"></i></li>
                        <li><i class="fa-brands fa-linkedin fa-2x"></i></li>
                    </ul>
                    <ul>
                        <li id="blist4">site design / logo (c) SmartHire Inc.<br> licensed under SmartHire Inc.</li>
                    </ul>
                </div>
            </div>
        </nav>
    <!-- Recruiter Chatbot FAB and Drawer -->
    <button class="ai-chat-fab" onclick="toggleRecruiterChat()" title="Open SmartHire AI Copilot">
        <i class="fa-solid fa-comments"></i>
    </button>

    <div class="ai-chat-drawer" id="recruiter-chat-drawer">
        <div class="ai-chat-header">
            <div style="display:flex; align-items:center; gap:8px;">
                <i class="fa-solid fa-robot" style="font-size:18px;"></i>
                <div>
                    <h4 style="margin:0; font-size:13px; font-weight:700;">SmartHire Recruiter Copilot</h4>
                    <span style="font-size:10px; opacity:0.8; font-weight:600;">Enriched database real-time intelligence</span>
                </div>
            </div>
            <button onclick="toggleRecruiterChat()" style="background:none; border:none; color:white; font-size:18px; cursor:pointer;">&times;</button>
        </div>
        
        <div class="ai-chat-body" id="recruiter-chat-messages">
            <div class="ai-msg bot">
                Hello! I am your AI Recruiter Copilot. 🚀<br><br>
                Since I am fully connected to your SmartHire database, you can ask me anything about your current job drives, applicant stats, or eligibility benchmarks! For example:
                <ul style="margin:6px 0 0 0; padding-left:15px; font-size:11px;">
                    <li><em>"Summarize active job vacancies for my company"</em></li>
                    <li><em>"Which candidate has the highest AI match score?"</em></li>
                    <li><em>"Are there any pending applications under review?"</em></li>
                </ul>
            </div>
        </div>
        
        <div class="ai-chat-footer">
            <input type="text" id="recruiter-chat-in" placeholder="Ask AI Copilot..." style="flex:1; border:1px solid #E2E8F0; border-radius:6px; padding:6px 12px; font-size:12px; outline:none;" onkeydown="if(event.key==='Enter')sendRecruiterChat()">
            <button onclick="sendRecruiterChat()" style="background:#4F46E5; color:white; border:none; border-radius:6px; width:32px; height:32px; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                <i class="fa-solid fa-paper-plane" style="font-size:12px;"></i>
            </button>
        </div>
    </div>

    <script>
        const recruiterChatHistory = [];
        
        function toggleRecruiterChat() {
            const drawer = document.getElementById('recruiter-chat-drawer');
            drawer.classList.toggle('open');
            if (drawer.classList.contains('open')) {
                document.getElementById('recruiter-chat-in').focus();
            }
        }
        
        async function sendRecruiterChat() {
            const inp = document.getElementById('recruiter-chat-in');
            const text = inp.value.trim();
            if (!text) return;
            inp.value = '';
            
            appendRecruiterMsg(text, 'user');
            
            const messagesContainer = document.getElementById('recruiter-chat-messages');
            const loader = document.createElement('div');
            loader.className = 'ai-msg bot ai-chat-loader';
            loader.innerHTML = '<span></span><span></span><span></span>';
            messagesContainer.appendChild(loader);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            
            const historyPayload = JSON.parse(JSON.stringify(recruiterChatHistory));
            recruiterChatHistory.push({ sender: 'user', text: text });
            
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
                loader.remove();
                
                appendRecruiterMsg(res.reply, 'bot');
                recruiterChatHistory.push({ sender: 'bot', text: res.reply });
                
            } catch (err) {
                console.error("Recruiter chat failed:", err);
                loader.remove();
                appendRecruiterMsg("Sorry, I encountered a communication hold. Please try again.", 'bot');
            }
        }
        
        function appendRecruiterMsg(text, sender) {
            const container = document.getElementById('recruiter-chat-messages');
            const msg = document.createElement('div');
            msg.className = 'ai-msg ' + sender;
            
            if (sender === 'bot') {
                msg.innerHTML = formatMarkdownToHTML(text);
            } else {
                msg.textContent = text;
            }
            
            container.appendChild(msg);
            container.scrollTop = container.scrollHeight;
        }
        
        function formatMarkdownToHTML(text) {
            return text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`([^`]+)`/g, '<code>$1</code>')
                .replace(/\n/g, '<br>');
        }
    </script>

</body>
</html>