<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "password";
$dbname     = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = trim($_POST['uname']);
    $pwd   = trim($_POST['pwd']);
    $type  = $_POST['type'];

    // ── Admin login ─────────────────────────────────────────
    if ($type === "Admin") {
        $validAdmin = (
            ($uname === "admin@smarthire.ai" && $pwd === "admin123") ||
            ($uname === "admin@abc.com"       && $pwd === "shakira")
        );
        if ($validAdmin) {
            $_SESSION['email'] = $uname;
            $_SESSION['type']  = 'Admin';
            echo "<script>window.location.replace('admin_dash.php');</script>";
        } else {
            echo "<script>alert('Wrong admin credentials!'); window.location.replace('index.html');</script>";
        }
        $conn->close();
        exit();
    }

    // ── Student / Company login ──────────────────────────────
    if ($type === "Student") {
        $sql    = "SELECT pwd FROM students WHERE email = ?";
        $redir  = "student_dash.php";
    } else {
        $sql    = "SELECT pwd FROM companys WHERE email = ?";
        $redir  = "company_dash.php";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('User does not exist!'); window.location.replace('index.html');</script>";
    } else {
        $row = $result->fetch_assoc();
        if ($row['pwd'] === $pwd) {
            $_SESSION['email'] = $uname;
            $_SESSION['type']  = $type;
            echo "<script>window.location.replace('" . $redir . "');</script>";
        } else {
            echo "<script>alert('Wrong password!'); window.location.replace('index.html');</script>";
        }
    }
    $stmt->close();
}

$conn->close();
?>