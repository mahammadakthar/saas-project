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
    <title>Create Vacancy - SmartHire AI</title>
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

        .vacancy-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
            padding: 40px !important;
        }

        .form-header {
            margin-bottom: 30px;
            border-bottom: 1px solid #F1F5F9;
            padding-bottom: 20px;
        }

        .form-header h2 {
            font-size: 24px;
            color: #0F172A;
            margin: 0 0 8px 0;
            font-weight: 700;
        }

        .form-header p {
            color: #64748B;
            font-size: 14px;
            margin: 0;
        }

        .section-subtitle {
            font-size: 16px;
            font-weight: 700;
            color: #0D9488;
            margin: 24px 0 16px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px 24px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group-custom {
            display: flex;
            flex-direction: column;
        }

        .btn-vacancy-submit {
            background: #0D9488 !important;
            color: white !important;
            padding: 14px 28px !important;
            border-radius: 10px !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            margin-top: 30px;
            width: 100% !important;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.2) !important;
        }

        .btn-vacancy-submit:hover {
            background: #0b7a70 !important;
            box-shadow: 0 6px 20px rgba(13, 148, 136, 0.3) !important;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #64748B;
        }
    </style>
</head>
<body>

    <!-- Header navigation -->
    <nav class="navbar navbar-fixed-top navbar-custom">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="nav-logo-container" href="company_dash.php">
                    <div class="nav-logo-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <span class="nav-logo-text">SmartHire<span class="nav-logo-badge">AI</span></span>
                </a>
            </div>
            <ul class="nav navbar-nav navbar-right navbar-nav-custom">
                <li><a href="company_dash.php"><i class="fa-solid fa-chevron-left"></i> Dashboard</a></li>
                <li><a href="index.html"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Create Vacancy logic -->
    <?php
    require_once 'config.php';
    $conn = getDBConnection();
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $job_title = $_POST['job_title'];
        $salary = $_POST['salary'];
        $deadline = $_POST['deadline'];
        $bond = $_POST['bond'];
        $year = $_POST['year'];
        $cpi = $_POST['cpi'];
        $twp = $_POST['12p'];
        $tenp = $_POST['10p'];
        $branch = $_POST['branch'];
        $age = $_POST['age'];
        $degree = $_POST['degree'];
        $location = $_POST['location'];
        
        $sql = "INSERT INTO vacancy(company_name, job_title, salary, location, deadline, bond, age_e, degree_e, cpi_e, year_e, 12p_e, 10p_e) 
                VALUES(\"" . $_SESSION['name'] . "\", \"" . $job_title . "\", " . $salary . ", \"" . $location . "\", \"" . $deadline . "\", " . $bond . ", " . $age . ", \"" . $degree . "\", " . $cpi . ", " . $year . ", " . $twp . ", " . $tenp . ")";
        
        if ($conn->query($sql) === TRUE) {
            $conn->close();
            echo "<script type='text/javascript'>
                    alert('Vacancy Created Successfully!');
                    window.location.replace('company_dash.php');
                  </script>";
        } else {
            echo "<div class='alert alert-danger'>Error creating vacancy: " . $conn->error . "</div>";
        }
    }
    ?>

    <!-- Form Container -->
    <div class="vacancy-container">
        <div class="form-card">
            
            <div class="form-header">
                <h2>Create Job Vacancy</h2>
                <p>Publish a new employment drive containing specific academic and age eligibility parameters.</p>
            </div>
            
            <form action="vacancy.php" method="POST">
                
                <div class="section-subtitle">
                    <i class="fa-solid fa-briefcase"></i> Job details & Compensation
                </div>
                
                <div class="form-grid">
                    <div class="form-group-custom">
                        <label for="job_title">Job Title</label>
                        <input type="text" placeholder="Ex. Software Engineer" name="job_title" id="job_title" required>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="salary">Compensation Package (LPA)</label>
                        <input type="decimal" placeholder="Ex. 12.5" name="salary" id="salary" required step="0.1">
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="location">Location</label>
                        <input type="text" placeholder="Ex. Bangalore" name="location" id="location" required>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="deadline">Application Deadline</label>
                        <input type="date" name="deadline" id="deadline" required>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="bond">Service Bond (Years)</label>
                        <input type="number" placeholder="Enter 0 if none" name="bond" id="bond" required>
                    </div>
                </div>

                <div class="section-subtitle" style="margin-top: 30px;">
                    <i class="fa-solid fa-user-shield"></i> Academic Eligibility Requirements
                </div>

                <div class="form-grid">
                    <div class="form-group-custom">
                        <label for="10p">Min. 10th Percentage (%)</label>
                        <input type="decimal" placeholder="Ex. 60.00" name="10p" id="10p" required step="0.01">
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="12p">Min. 12th Percentage (%)</label>
                        <input type="decimal" placeholder="Ex. 60.00" name="12p" id="12p" required step="0.01">
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="year">Graduation Year</label>
                        <input type="number" placeholder="Ex. 2026" name="year" id="year" required>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="cpi">Min. CPI Score Required</label>
                        <input type="decimal" placeholder="Ex. 7.50" name="cpi" id="cpi" required step="0.01">
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="degree">Eligible Course</label>
                        <select name="degree" id="degree" required>
                            <option value="B.Tech">B.Tech</option>
                            <option value="M.Tech">M.Tech</option>
                            <option value="B.E">B.E</option>
                            <option value="M.E">M.E</option>
                            <option value="BCA">BCA</option>
                            <option value="MCA">MCA</option>
                            <option value="MSC">MSC</option>
                        </select>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="branch">Eligible Branch</label>
                        <select name="branch" id="branch" required>
                            <option value="CSE">CSE</option>
                            <option value="IT">IT</option>
                            <option value="ECE">ECE</option>
                            <option value="MEE">MEE</option>
                            <option value="MSME">MSME</option>
                            <option value="CHE">CHE</option>
                        </select>
                    </div>
                    
                    <div class="form-group-custom">
                        <label for="age">Maximum Age Limit</label>
                        <input type="number" placeholder="Ex. 26" name="age" id="age" required>
                    </div>
                </div>
                
                <hr style="border-color: #F1F5F9; margin-top: 30px;">
                
                <p style="font-size: 13px; color: #64748B; text-align: center;">
                    By publishing this job drive you agree to the SmartHire AI placement compliance guidelines.
                </p>
                
                <button type="submit" class="btn btn-vacancy-submit">
                    <i class="fa-solid fa-briefcase"></i> Create Vacancy
                </button>
                
                <div class="back-link">
                    Cancel and return to <a href="company_dash.php" style="color:#0D9488 !important; font-weight: 600;">Dashboard</a>
                </div>
                
            </form>
            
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
    </footer>

</body>
</html>