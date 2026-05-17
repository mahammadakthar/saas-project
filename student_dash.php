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
    <title>Student Dashboard - SmartHire AI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="CSS/style1.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    
    <style>
        body {
            background-color: #F8FAFC !important;
            padding-top: 80px !important;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            background: #4F46E5;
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
            background: #EEF2FF;
            color: #4F46E5;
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

        .navbar-nav-custom li.ai-btn-item a {
            background: linear-gradient(135deg, #4F46E5, #0D9488) !important;
            color: white !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2) !important;
        }

        .navbar-nav-custom li.ai-btn-item a:hover {
            opacity: 0.95;
            transform: translateY(-1px);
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

        /* Profile details custom style */
        .profile-avatar-wrapper {
            text-align: center;
            margin-bottom: 24px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #EEF2FF;
            color: #4F46E5;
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

        /* Interactive active rows */
        .clist-row {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .clist-row:hover {
            background: #EEF2FF !important;
        }

        .clist-row.active-selection {
            background: #EEF2FF !important;
            border-left: 4px solid #4F46E5 !important;
        }

        /* Status log message styling */
        #nouse {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            color: #475569;
            margin-top: 15px;
            display: none;
        }
        
        #nouse:not(:empty) {
            display: block;
            border-color: #86EFAC;
            background: #F0FDF4;
            color: #166534;
        }

        /* ── Job Cards ── */
        .jobs-section { margin-bottom: 32px; }
        .jobs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-top: 16px; }
        .job-card {
            background: #fff; border: 1px solid #E2E8F0; border-radius: 12px;
            padding: 20px; transition: all 0.2s; cursor: pointer; position: relative;
        }
        .job-card:hover { border-color: #4F46E5; box-shadow: 0 4px 20px rgba(79,70,229,0.1); transform: translateY(-2px); }
        .job-card-company { font-size: 11px; color:#64748B; font-weight:600; text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px; }
        .job-card-title { font-size:17px; font-weight:700; color:#0F172A; margin-bottom:8px; }
        .job-card-meta { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
        .job-tag { background:#F1F5F9; color:#475569; font-size:11px; padding:3px 8px; border-radius:20px; font-weight:500; }
        .job-tag.salary { background:#F0FDF4; color:#166534; }
        .job-card-footer { display:flex; align-items:center; justify-content:space-between; }
        .eligibility-pill { font-size:11px; padding:3px 10px; border-radius:20px; font-weight:600; }
        .eligibility-pill.ok  { background:#F0FDF4; color:#166534; border:1px solid #BBF7D0; }
        .eligibility-pill.no  { background:#FFF5F5; color:#DC2626; border:1px solid #FED7D7; }
        .apply-btn-card {
            background: linear-gradient(135deg,#4F46E5,#0D9488); color:#fff;
            border:none; border-radius:8px; padding:7px 18px; font-size:13px;
            font-weight:600; cursor:pointer; transition:opacity .2s;
        }
        .apply-btn-card:hover { opacity:.9; }
        .apply-btn-card:disabled { background:#CBD5E1; cursor:not-allowed; }

        /* ── Apply Modal ── */
        .modal-overlay {
            display:none; position:fixed; inset:0; background:rgba(15,23,42,0.5);
            z-index:2000; align-items:center; justify-content:center;
        }
        .modal-overlay.open { display:flex; }
        .modal-box {
            background:#fff; border-radius:16px; width:100%; max-width:500px;
            margin:16px; box-shadow:0 20px 60px rgba(0,0,0,0.2);
            animation: slideUp .25s ease;
        }
        @keyframes slideUp { from{transform:translateY(30px);opacity:0} to{transform:translateY(0);opacity:1} }
        .modal-header {
            padding:20px 24px 0; display:flex; justify-content:space-between; align-items:flex-start;
        }
        .modal-header h2 { font-size:18px; font-weight:700; color:#0F172A; margin:0; }
        .modal-close { background:none; border:none; font-size:22px; color:#94A3B8; cursor:pointer; line-height:1; }
        .modal-close:hover { color:#0F172A; }
        .modal-body { padding:20px 24px; }
        .modal-job-summary {
            background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px;
            padding:12px 16px; margin-bottom:20px; font-size:13px; color:#475569;
        }
        .modal-job-summary strong { color:#0F172A; display:block; font-size:15px; margin-bottom:4px; }
        .modal-label { font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px; }
        .resume-dropzone {
            border:2px dashed #CBD5E1; border-radius:10px; padding:28px 16px;
            text-align:center; cursor:pointer; transition:all .2s; background:#FAFAFA;
        }
        .resume-dropzone:hover, .resume-dropzone.drag { border-color:#4F46E5; background:#F0F0FF; }
        .resume-dropzone .dz-icon { font-size:28px; margin-bottom:6px; display:block; }
        .resume-dropzone .dz-label { font-size:13px; font-weight:600; color:#475569; }
        .resume-dropzone .dz-sub { font-size:11px; color:#94A3B8; margin-top:2px; }
        .file-chosen { margin-top:8px; font-size:12px; color:#4F46E5; font-weight:600; }
        .modal-footer-btns {
            padding:16px 24px; border-top:1px solid #F1F5F9;
            display:flex; gap:10px; justify-content:flex-end;
        }
        .btn-cancel { background:#F1F5F9; color:#475569; border:none; border-radius:8px; padding:9px 20px; font-size:13px; font-weight:600; cursor:pointer; }
        .btn-submit { background:linear-gradient(135deg,#4F46E5,#0D9488); color:#fff; border:none; border-radius:8px; padding:9px 24px; font-size:13px; font-weight:600; cursor:pointer; min-width:120px; }
        .btn-submit:disabled { background:#CBD5E1; cursor:not-allowed; }
        .modal-result { margin-top:14px; padding:10px 14px; border-radius:8px; font-size:13px; display:none; }
        .modal-result.success { background:#F0FDF4; border:1px solid #BBF7D0; color:#166534; }
        .modal-result.error   { background:#FFF5F5; border:1px solid #FED7D7; color:#DC2626; }
    </style>
    
    <script>
        function trclick(value, nme, element) {
            // Highlight the selected row
            document.querySelectorAll('.clist-row').forEach(row => {
                row.classList.remove('active-selection');
            });
            if (element) {
                element.classList.add('active-selection');
            }

            document.getElementById("nouse").innerHTML = "";
            document.getElementById("nouse").style.display = "none";
            
            if (value == "") {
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
                        document.getElementById("dispv").innerHTML = xmlhttp2.responseText;
                    }
                };
                
                xmlhttp1.open("GET", "getcompany.php?email=" + value, true);
                xmlhttp2.open("GET", "getvacancies.php?name=" + nme, true);
                xmlhttp1.send();
                xmlhttp2.send();
            }
        }
        
        function msg(job_id, s_mail, element) {
            if (job_id == "") {
                return;
            } else { 
                if (window.XMLHttpRequest) {
                    xmlhttp1 = new XMLHttpRequest();
                } else {
                    xmlhttp1 = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp1.onreadystatechange = function() {
                    if (xmlhttp1.readyState == 4 && xmlhttp1.status == 200) {
                        const statusBox = document.getElementById("nouse");
                        statusBox.innerHTML = xmlhttp1.responseText;
                        statusBox.style.display = "block";
                    }
                };
                xmlhttp1.open("GET", "check.php?job_id=" + job_id + "&s_mail=" + s_mail, true);
                xmlhttp1.send();
            }
        }
        
        // ── Open apply modal ──────────────────────────────────────────
        function openApplyModal(job_id, job_title, c_name, salary, location) {
            document.getElementById('modal-job-id').value   = job_id;
            document.getElementById('modal-c-name').value   = c_name;
            document.getElementById('modal-job-title').textContent = job_title + ' @ ' + c_name;
            document.getElementById('modal-job-meta').textContent  = '💰 Rs.' + salary + 'L/yr  📍 ' + location;
            document.getElementById('modal-file-name').textContent = '';
            document.getElementById('modal-resume-input').value    = '';
            document.getElementById('modal-result').style.display  = 'none';
            document.getElementById('modal-result').className      = 'modal-result';
            document.getElementById('btn-submit-apply').disabled   = false;
            document.getElementById('btn-submit-apply').textContent = '📤 Submit Application';
            document.getElementById('apply-modal').classList.add('open');
        }
        function closeApplyModal() {
            document.getElementById('apply-modal').classList.remove('open');
        }
        document.addEventListener('keydown', e => { if(e.key==='Escape') closeApplyModal(); });

        function handleModalFile(e) {
            const f = e.target.files[0];
            document.getElementById('modal-file-name').textContent = f ? '📎 ' + f.name : '';
        }

        async function submitApplication() {
            const job_id  = document.getElementById('modal-job-id').value;
            const c_name  = document.getElementById('modal-c-name').value;
            const fileInp = document.getElementById('modal-resume-input');
            const resultEl = document.getElementById('modal-result');
            const btn     = document.getElementById('btn-submit-apply');

            if (!fileInp.files[0]) {
                resultEl.className = 'modal-result error';
                resultEl.textContent = '⚠️ Please upload your resume before applying.';
                resultEl.style.display = 'block';
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Submitting...';
            resultEl.style.display = 'none';

            const fd = new FormData();
            fd.append('job_id', job_id);
            fd.append('c_name', c_name);
            fd.append('resume', fileInp.files[0]);

            try {
                const res  = await fetch('apply_with_resume.php', { method: 'POST', body: fd });
                const data = await res.json();

                resultEl.style.display = 'block';
                if (data.success) {
                    resultEl.className = 'modal-result success';
                    resultEl.textContent = '✅ ' + data.message;
                    btn.textContent = '✅ Applied!';
                    // Refresh job cards after 1.5s
                    setTimeout(() => { closeApplyModal(); location.reload(); }, 1800);
                } else {
                    resultEl.className = 'modal-result error';
                    resultEl.textContent = '❌ ' + data.error;
                    btn.disabled = false;
                    btn.textContent = '📤 Submit Application';
                }
            } catch(err) {
                resultEl.className = 'modal-result error';
                resultEl.textContent = '❌ Network error. Please try again.';
                btn.disabled = false;
                btn.textContent = '📤 Submit Application';
            }
        }

        // Legacy apply_fun kept for getvacancies.php compatibility
        function apply_fun(job_id, s_mail, c_name, element) {
            openApplyModal(job_id, 'Job #'+job_id, c_name, '', '');
        }
        
        // Reusable PDF.js worker setup
        if (typeof pdfjsLib !== 'undefined') {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
        }

        async function handleResumeUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const statusDiv = document.getElementById('upload-status');
            const statusText = document.getElementById('status-text');
            const successDiv = document.getElementById('upload-success');
            const successDetails = document.getElementById('success-details');

            statusDiv.style.display = 'block';
            successDiv.style.display = 'none';
            statusText.textContent = 'Processing file...';

            try {
                let text = '';
                if (file.name.toLowerCase().endsWith('.pdf')) {
                    statusText.textContent = 'Extracting PDF text...';
                    const arrayBuffer = await file.arrayBuffer();
                    const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                    let fullText = "";
                    for (let i = 1; i <= Math.min(pdf.numPages, 5); i++) {
                        const page = await pdf.getPage(i);
                        const content = await page.getTextContent();
                        fullText += content.items.map(s => s.str).join(' ') + "\n";
                    }
                    text = fullText;
                } else {
                    statusText.textContent = 'Reading text file...';
                    text = await file.text();
                }

                if (!text.trim()) {
                    throw new Error("Unable to extract text from resume file.");
                }

                statusText.textContent = 'Analyzing and auto-filling profile (AI)...';

                const response = await fetch('parse_resume.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ text: text })
                });

                if (!response.ok) {
                    throw new Error("Parser server returned error code " + response.status);
                }

                const result = await response.json();
                if (!result.success) {
                    throw new Error(result.error || "Parsing failed.");
                }

                statusDiv.style.display = 'none';
                successDiv.style.display = 'block';

                let details = `Parsed: ${result.data.skills.length} skills, ${result.data.projects.length} projects.`;
                if (result.cpi_updated) {
                    details += `\nCPI Updated to ${result.cpi_updated}!`;
                    setTimeout(() => window.location.reload(), 2000);
                }
                successDetails.innerText = details;

            } catch (err) {
                console.error("Resume auto-fill error:", err);
                statusDiv.style.display = 'none';
                alert("AI Auto-Fill Error: " + err.message);
            }
        }
    </script>
</head>
<body>

    <!-- Top Glass Navigation -->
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
                <li class="ai-btn-item"><a href="student_ai_eval.php" style="color:white !important;"><i class="fa-solid fa-robot"></i> ★ AI Screening Hub</a></li>
                <li><a href="delete_student.php"><i class="fa-regular fa-trash-can"></i> Delete Account</a></li>
                <li><a href="index.html"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Workspace Container -->
    <div id="dash">

        <div class="dashboard-header">
            <div>
                <h1>Student Dashboard</h1>
                <p>Welcome to your hiring and intelligence screening portal</p>
            </div>
        </div>

        <!-- ═══ BROWSE JOBS SECTION ═══ -->
        <div class="jobs-section">
            <h3 style="font-size:20px; margin:0 0 4px 0; color:#0F172A; font-weight:700;">
                <i class="fa-solid fa-briefcase" style="color:#4F46E5; margin-right:8px;"></i>Open Job Vacancies
            </h3>
            <p style="font-size:13px; color:#64748B; margin:0 0 4px 0;">Select a position, upload your resume and apply in one click.</p>
            <div class="jobs-grid">
            <?php
            require_once 'config.php';
            $conn2 = getDBConnection();
            $s_email = $_SESSION['email'];

            // Fetch student profile for eligibility check
            $sr = $conn2->query("SELECT * FROM students WHERE email='" . $conn2->real_escape_string($s_email) . "'");
            $sp = $sr->fetch_assoc();

            // Fetch existing applications by this student
            $applied_ids = [];
            $ar = $conn2->query("SELECT job_id FROM applications WHERE s_mail='" . $conn2->real_escape_string($s_email) . "'");
            while($arow = $ar->fetch_assoc()) $applied_ids[] = $arow['job_id'];

            // Fetch all vacancies
            $vr = $conn2->query("SELECT * FROM vacancy ORDER BY job_id DESC");
            while ($vrow = $vr->fetch_assoc()):
                $eligible = (
                    $sp['degree'] == $vrow['degree_e'] &&
                    $sp['cpi']    >= $vrow['cpi_e'] &&
                    $sp['year']   >= $vrow['year_e'] &&
                    $sp['12p']    >= $vrow['12p_e'] &&
                    $sp['10p']    >= $vrow['10p_e']
                );
                $already = in_array($vrow['job_id'], $applied_ids);
                $deadline = $vrow['deadline'] ? date('d M Y', strtotime($vrow['deadline'])) : 'Open';
                $deadlineOver = $vrow['deadline'] && strtotime($vrow['deadline']) < time();
            ?>
            <div class="job-card">
                <div class="job-card-company">
                    <i class="fa-regular fa-building" style="margin-right:4px;"></i>
                    <?php echo htmlspecialchars($vrow['company_name']); ?>
                </div>
                <div class="job-card-title"><?php echo htmlspecialchars($vrow['job_title']); ?></div>
                <div class="job-card-meta">
                    <span class="job-tag salary">💰 Rs.<?php echo number_format($vrow['salary'],2); ?>L</span>
                    <span class="job-tag">📍 <?php echo htmlspecialchars($vrow['location']); ?></span>
                    <span class="job-tag">🎓 <?php echo htmlspecialchars($vrow['degree_e']); ?></span>
                    <span class="job-tag">📊 Min CPI: <?php echo $vrow['cpi_e']; ?></span>
                    <span class="job-tag" style="<?php echo $deadlineOver ? 'color:#DC2626;' : ''; ?>">📅 <?php echo $deadline; ?></span>
                </div>
                <div class="job-card-footer">
                    <?php if ($eligible): ?>
                        <span class="eligibility-pill ok">✅ Eligible</span>
                    <?php else: ?>
                        <span class="eligibility-pill no">❌ Not Eligible</span>
                    <?php endif; ?>

                    <?php if ($already): ?>
                        <button class="apply-btn-card" disabled>✅ Applied</button>
                    <?php elseif ($deadlineOver): ?>
                        <button class="apply-btn-card" disabled>⏰ Closed</button>
                    <?php elseif ($eligible): ?>
                        <button class="apply-btn-card" onclick="openApplyModal(
                            '<?php echo $vrow['job_id']; ?>',
                            '<?php echo addslashes($vrow['job_title']); ?>',
                            '<?php echo addslashes($vrow['company_name']); ?>',
                            '<?php echo $vrow['salary']; ?>',
                            '<?php echo addslashes($vrow['location']); ?>'
                        )">Apply Now →</button>
                    <?php else: ?>
                        <button class="apply-btn-card" disabled title="You do not meet the eligibility criteria">Apply Now</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            </div>
        </div>
        <!-- ═══ END BROWSE JOBS ═══ -->

        <div class="row">
            
            <!-- Left Grid: Student Profile Card -->
            <div class="col-md-4">
                <div class="well">
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <?php
                        require_once 'config.php';
                        $conn = getDBConnection();
                        $sql = "SELECT * FROM students WHERE email=\"" . $_SESSION['email'] . "\"";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        ?>
                        <h3 class="profile-name"><?php echo $row['name']; ?></h3>
                        <div class="profile-email"><?php echo $row['email']; ?></div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table" style="border:none !important; box-shadow:none !important;">
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-size:12px;">Degree</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-weight:600; text-align:right; color:#0F172A;"><?php echo $row['degree']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-size:12px;">Branch</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-weight:600; text-align:right; color:#0F172A;"><?php echo $row['branch']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-size:12px;">Year of Passing</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-weight:600; text-align:right; color:#0F172A;"><?php echo $row['year']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-size:12px;">D.O.B</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-weight:600; text-align:right; color:#0F172A;"><?php echo $row['dob']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-size:12px;">Contact</th>
                                <td style="border-bottom:1px solid #F1F5F9 !important; padding:10px 0 !important; font-weight:600; text-align:right; color:#0F172A;"><?php echo $row['phone']; ?></td>
                            </tr>
                            <tr>
                                <th style="background:transparent !important; padding:10px 0 !important; font-size:12px;">CPI / CGPA</th>
                                <td style="padding:10px 0 !important; font-weight:600; text-align:right; color:#4F46E5;"><?php echo $row['cpi']; ?> / 10.00</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- AI Profile Auto-Fill Card -->
                <div class="well" style="margin-top: 20px; border: 1px dashed #C7D2FE; background: #FAF9FF; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h3 style="font-size: 16px; margin: 0 0 8px 0; color: #4F46E5; display: flex; align-items: center; gap: 8px; font-weight: 700;">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> AI Profile Auto-Fill
                    </h3>
                    <p style="font-size: 11px; color:#64748B; margin-bottom: 12px; line-height: 1.4;">
                        Upload your PDF/TXT resume to automatically parse and update your CGPA/CPI and AI profile data immediately.
                    </p>
                    
                    <div style="position:relative; border:2px dashed #CBD5E1; border-radius:8px; padding:20px 10px; text-align:center; background:#FFF; cursor:pointer; transition:all 0.2s;" 
                         id="dropzone" 
                         onclick="document.getElementById('resume-file').click()"
                         onmouseover="this.style.borderColor='#4F46E5'; this.style.background='#F8FAFF';"
                         onmouseout="this.style.borderColor='#CBD5E1'; this.style.background='#FFF';">
                        <input type="file" id="resume-file" accept=".pdf,.txt" style="display:none;" onchange="handleResumeUpload(event)">
                        <div style="font-size:24px; margin-bottom:4px;">☁️</div>
                        <strong style="font-size:12px; color:#475569; display:block;">Click or Drag Resume here</strong>
                        <span style="font-size:10px; color:#94A3B8;">PDF or TXT (Max 5MB)</span>
                    </div>
                    
                    <div id="upload-status" style="margin-top:10px; display:none; font-size:11px;">
                        <div class="alert alert-info" style="margin:0; padding:8px 12px; font-size:11px; display:flex; align-items:center; gap:8px; background:#EFF6FF; border:1px solid #BFDBFE; color:#1E40AF;">
                            <span class="spinner-border" style="width:12px; height:12px; border:2px solid #1E40AF; border-top-color:transparent; border-radius:50%; display:inline-block; animation:spin 1s linear infinite;"></span>
                            <span id="status-text">Reading file...</span>
                        </div>
                    </div>
                    
                    <div id="upload-success" style="margin-top:10px; display:none;">
                        <div class="alert alert-success" style="margin:0; padding:8px 12px; font-size:11px; background:#F0FDF4; border:1px solid #BBF7D0; color:#166534;">
                            <strong>✅ Success!</strong> Profile updated from resume.
                            <div style="margin-top:4px; font-size:10px; color:#15803D;" id="success-details"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Grid: Selected Company Profile & Vacancies -->
            <div class="col-md-5">
                
                <!-- Company Details Card -->
                <div class="well" style="margin-bottom: 20px;">
                    <h3 style="font-size: 18px; margin: 0 0 16px 0; color: #4F46E5; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-regular fa-building"></i> Company Information
                    </h3>
                    
                    <div id="display">
                        <div style="text-align:center; padding:30px; color:#94A3B8;">
                            <i class="fa-regular fa-building" style="font-size: 40px; margin-bottom: 12px; display:block;"></i>
                            Select a company from the list to view profile and vacancy details
                        </div>
                    </div>
                </div>

                <!-- Status Log Message Box -->
                <div id="nouse"></div>
                
                <!-- Job Vacancies Card -->
                <div class="well">
                    <h3 style="font-size: 18px; margin: 0 0 16px 0; color: #0D9488; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-briefcase"></i> Active Job Vacancies
                    </h3>
                    
                    <div id="dispv">
                        <div style="text-align:center; padding:15px; color:#94A3B8; font-size: 13px;">
                            No active jobs loaded
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Grid: List of Active Companies -->
            <div class="col-md-3">
                <div class="well">
                    <h3 style="font-size: 18px; margin: 0 0 10px 0; color: #0F172A;">Organizations</h3>
                    <p style="font-size: 12px; color:#64748B; margin-bottom: 20px;">Select a company below to inspect details:</p>
                    
                    <?php
                    $sql_comp = "SELECT name, email FROM companys";
                    $res_comp = $conn->query($sql_comp);
                    
                    echo "<div class=\"table-responsive\" style=\"box-shadow:none !important; border:1px solid #E2E8F0 !important;\">";
                    echo "  <table class=\"table\">";
                    echo "    <thead>";
                    echo "      <tr>";
                    echo "        <th style=\"font-size: 11px;\">Company</th>";
                    echo "        <th class=\"hidden\">Email</th>";
                    echo "      </tr>";
                    echo "    </thead>";
                    echo "    <tbody>";
                    
                    while ($row_comp = $res_comp->fetch_assoc()) {
                        echo "      <tr class=\"clist-row\" onclick=\"trclick('" . $row_comp['email'] . "','" . $row_comp['name'] . "', this)\">";
                        echo "        <td style=\"font-weight: 600; color: #0F172A;\"><i class=\"fa-regular fa-building\" style=\"margin-right:6px; color:#4F46E5;\"></i> " . $row_comp['name'] . "</td>";
                        echo "        <td class=\"hidden\">" . $row_comp['email'] . "</td>";
                        echo "      </tr>";
                    }
                    
                    echo "    </tbody>";
                    echo "  </table>";
                    echo "</div>";
                    $conn->close();
                    ?>
                </div>
            </div>

        </div>
        
    </div>

    <!-- ═══ APPLY MODAL ═══ -->
    <div id="apply-modal" class="modal-overlay" onclick="if(event.target===this)closeApplyModal()">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>📄 Apply for Position</h2>
                    <p style="font-size:12px;color:#64748B;margin:4px 0 0;">Upload your resume to complete the application</p>
                </div>
                <button class="modal-close" onclick="closeApplyModal()">✕</button>
            </div>
            <div class="modal-body">
                <div class="modal-job-summary">
                    <strong id="modal-job-title">Job Title</strong>
                    <span id="modal-job-meta" style="font-size:12px;"></span>
                </div>

                <label class="modal-label">Upload Resume <span style="color:#DC2626;">*</span></label>
                <div class="resume-dropzone" id="modal-dropzone"
                     onclick="document.getElementById('modal-resume-input').click()"
                     ondragover="event.preventDefault();this.classList.add('drag')"
                     ondragleave="this.classList.remove('drag')"
                     ondrop="event.preventDefault();this.classList.remove('drag');document.getElementById('modal-resume-input').files=event.dataTransfer.files;handleModalFile({target:document.getElementById('modal-resume-input')})">
                    <span class="dz-icon">☁️</span>
                    <div class="dz-label">Click or drag your resume here</div>
                    <div class="dz-sub">PDF, DOC, DOCX or TXT — Max 5MB</div>
                </div>
                <input type="file" id="modal-resume-input" accept=".pdf,.doc,.docx,.txt"
                       style="display:none" onchange="handleModalFile(event)">
                <div id="modal-file-name" class="file-chosen"></div>

                <div id="modal-result" class="modal-result"></div>

                <input type="hidden" id="modal-job-id">
                <input type="hidden" id="modal-c-name">
            </div>
            <div class="modal-footer-btns">
                <button class="btn-cancel" onclick="closeApplyModal()">Cancel</button>
                <button class="btn-submit" id="btn-submit-apply" onclick="submitApplication()">📤 Submit Application</button>
            </div>
        </div>
    </div>
    <!-- ═══ END APPLY MODAL ═══ -->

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
    </footer>

</body>
</html>