<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thriftify";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $conn->real_escape_string($_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM admin_users WHERE username='$user' LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        if(password_verify($pass, $row['password'])){
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='admin-login.html';</script>";
        }
    } else {
        echo "<script>alert('Username not found!'); window.location.href='admin-login.html';</script>";
    }
}
?>
