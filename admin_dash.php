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
    <title>Admin Dashboard - SmartHire AI</title>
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

        .dashboard-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        /* Control Panel card style */
        .control-panel {
            background: white !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
            padding: 30px !important;
            margin-bottom: 30px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03) !important;
        }

        .admin-select-wrapper {
            display: flex;
            gap: 15px;
            max-width: 600px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        .admin-select {
            flex: 1;
            min-width: 250px;
            margin-bottom: 0 !important;
        }

        .btn-admin-submit {
            background: #4F46E5 !important;
            padding: 12px 28px !important;
            font-size: 14px !important;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2) !important;
        }

        .result-title {
            font-size: 20px;
            font-weight: 700;
            color: #0F172A;
            margin: 24px 0 16px 0;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
    </style>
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
                <li><a href="delete_student_a.php"><i class="fa-regular fa-trash-can"></i> Delete Student</a></li>
                <li><a href="delete_company_a.php"><i class="fa-regular fa-trash-can"></i> Delete Company</a></li>
                <li><a href="index.html"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Workspace Container -->
    <div id="dash">
        
        <div class="dashboard-header">
            <div>
                <h1>Admin Control Center</h1>
                <p>Compile placements reports, view registrations database statistics, and run queries.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="control-panel">
                    
                    <h3 style="font-size: 18px; margin: 0 0 20px 0; text-align: center; color: #475569;">
                        Select Query to Run
                    </h3>
                    
                    <form method="POST" action="">
                        <div class="admin-select-wrapper">
                            <select name="name" class="admin-select" required>
                                <option value="" disabled selected>SELECT DATA VIEW</option>
                                <option value="TOTAL REGISTERED STUDENTS">TOTAL REGISTERED STUDENTS</option>
                                <option value="TOTAL PLACED STUDENTS">TOTAL PLACED STUDENTS</option>
                                <option value="TOTAL REGISTERED COMPANIES">TOTAL REGISTERED COMPANIES</option>
                                <option value="STUDENTS PLACED IN BANGLORE">STUDENTS PLACED IN BANGALORE</option>
                                <option value="STUDENTS PLACED AS DEVELOPERS">STUDENTS PLACED AS DEVELOPERS</option>
                                <option value="TOTAL VACANCIES">TOTAL VACANCIES</option>
                            </select>
                            
                            <button type="submit" class="btn btn-admin-submit">
                                <i class="fa-solid fa-database"></i> Run Database Query
                            </button>
                        </div>
                    </form>

                    <hr style="border-color: #F1F5F9; margin: 30px 0;">

                    <!-- Display Query Output Tables dynamically -->
                    <div id="query-result">
                    <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "password";
                    $dbname = "project";
                    
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
                    }
                    
                    if (isset($_POST['name'])) {
                        $query_name = $_POST['name'];
                        
                        if ($query_name == "TOTAL REGISTERED STUDENTS") {
                            $sql = "SELECT * FROM students";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-solid fa-graduation-cap' style='color:#4F46E5;'></i> REGISTERED STUDENTS</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Name</th><th>Email</th><th>Contact No.</th><th>D.O.B.</th><th>Degree</th><th>Branch</th><th>Year</th><th>C.P.I.</th><th>12th %</th><th>10th %</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td>" . $row["name"] . "</td><td>" . $row["email"] . "</td><td>" . $row["phone"] . "</td><td>" . $row["dob"] . "</td><td>" . $row["degree"] . "</td><td> " . $row["branch"] . "</td><td>" . $row["year"] . "</td><td>" . $row["cpi"] . "</td><td>" . $row["12p"] . "</td><td>" . $row["10p"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 results found</div>";
                            }
                        }
                        
                        elseif ($query_name == "TOTAL VACANCIES") {
                            $sql = "SELECT * FROM vacancy";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-solid fa-briefcase' style='color:#0D9488;'></i> ACTIVE JOB VACANCIES</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Company Name</th><th>Job Title</th><th>Salary</th><th>Location</th><th>Bond (Yrs)</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td style='font-weight:600; color:#0F172A;'>" . $row["company_name"] . "</td><td>" . $row["job_title"] . "</td><td>" . $row["salary"] . " LPA</td><td>" . $row["location"] . "</td><td> " . $row["bond"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 results found</div>";
                            }
                        }
                        
                        elseif ($query_name == "TOTAL REGISTERED COMPANIES") {
                            $sql = "SELECT * FROM companys";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-regular fa-building' style='color:#0D9488;'></i> REGISTERED COMPANIES</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Location</th><th>C.E.O.</th><th>C.T.O</th><th>H.R.</th><th>Worth (Cr)</th><th>Founded</th><th>Founder</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td style='font-weight:600; color:#0F172A;'>" . $row["name"] . "</td><td>" . $row["email"] . "</td><td> " . $row["phone"] . "</td><td> " . $row["location"] . "</td><td> " . $row["ceo"] . "</td><td> " . $row["cto"] . "</td><td> " . $row["hr"] . "</td><td> " . $row["worth"] . "</td><td> " . $row["founded"] . "</td><td> " . $row["founder"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 results found</div>";
                            }
                        }
                        
                        elseif ($query_name == "TOTAL PLACED STUDENTS") {
                            $sql = "SELECT * FROM students as S,applications as A,vacancy as V where S.email=A.s_mail and A.job_id=V.job_id and A.status=1";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-solid fa-award' style='color:#D97706;'></i> STUDENTS SUCCESFULLY PLACED</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Name</th><th>Email</th><th>Contact No.</th><th>Degree</th><th>Branch</th><th>C.P.I.</th><th>12th %</th><th>10th %</th><th>Company</th><th>Job Title</th><th>Salary</th><th>Location</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td>" . $row["name"] . "</td><td>" . $row["email"] . "</td><td>" . $row["phone"] . "</td><td>" . $row["degree"] . "</td><td> " . $row["branch"] . "</td><td>" . $row["cpi"] . "</td><td>" . $row["12p"] . "</td><td>" . $row["10p"] . "</td><td style='font-weight:600; color:#0F172A;'>" . $row["company_name"] . "</td><td style='font-weight:600; color:#4F46E5;'>" . $row["job_title"] . "</td><td>" . $row["salary"] . " LPA</td><td>" . $row["location"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 placed students found</div>";
                            }
                        }
                        
                        elseif ($query_name == "STUDENTS PLACED IN BANGLORE") {
                            $sql = "SELECT * FROM students as S,applications as A,vacancy as V where S.email=A.s_mail and A.job_id=V.job_id and A.status=1 and V.location='Banglore'";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-solid fa-map-location-dot' style='color:#0D9488;'></i> STUDENTS PLACED IN BANGALORE</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Name</th><th>Email</th><th>Contact No.</th><th>Degree</th><th>Branch</th><th>C.P.I.</th><th>12th %</th><th>10th %</th><th>Company</th><th>Job Title</th><th>Salary</th><th>Location</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td>" . $row["name"] . "</td><td>" . $row["email"] . "</td><td>" . $row["phone"] . "</td><td>" . $row["degree"] . "</td><td> " . $row["branch"] . "</td><td>" . $row["cpi"] . "</td><td>" . $row["12p"] . "</td><td>" . $row["10p"] . "</td><td style='font-weight:600; color:#0F172A;'>" . $row["company_name"] . "</td><td style='font-weight:600; color:#4F46E5;'>" . $row["job_title"] . "</td><td>" . $row["salary"] . " LPA</td><td>" . $row["location"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 students placed in Bangalore found</div>";
                            }
                        }
                        
                        elseif ($query_name == "STUDENTS PLACED AS DEVELOPERS") {
                            $sql = "SELECT * FROM students as S,applications as A,vacancy as V where S.email=A.s_mail and A.job_id=V.job_id and A.status=1 and V.job_title='Developer'";
                            $result = $conn->query($sql);
                            
                            echo "<div class='result-title'><i class='fa-solid fa-code' style='color:#4F46E5;'></i> STUDENTS PLACED AS DEVELOPERS</div>";
                            if ($result->num_rows > 0) {
                                echo "<div class='table-responsive'>";
                                echo "  <table class='table table-hover'>";
                                echo "    <thead>";
                                echo "      <tr><th>Name</th><th>Email</th><th>Contact No.</th><th>Degree</th><th>Branch</th><th>C.P.I.</th><th>12th %</th><th>10th %</th><th>Company</th><th>Job Title</th><th>Salary</th><th>Location</th></tr>";
                                echo "    </thead>";
                                echo "    <tbody>";
                                while ($row = $result->fetch_assoc()) {
                                    echo "      <tr><td>" . $row["name"] . "</td><td>" . $row["email"] . "</td><td>" . $row["phone"] . "</td><td>" . $row["degree"] . "</td><td> " . $row["branch"] . "</td><td>" . $row["cpi"] . "</td><td>" . $row["12p"] . "</td><td>" . $row["10p"] . "</td><td style='font-weight:600; color:#0F172A;'>" . $row["company_name"] . "</td><td style='font-weight:600; color:#4F46E5;'>" . $row["job_title"] . "</td><td>" . $row["salary"] . " LPA</td><td>" . $row["location"] . "</td></tr>";
                                }
                                echo "    </tbody>";
                                echo "  </table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning text-center'>0 students placed as Developers found</div>";
                            }
                        }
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
    </footer>

</body>
</html>