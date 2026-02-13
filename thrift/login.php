<?php
// Start session to store user information (optional)
session_start();

// Sample hardcoded credentials for demonstration
$valid_donors = [
    "donor1" => "password1",   // username => password
    "donor2" => "password2"
];

$valid_receivers = [
    "receiver1" => "password1",  // username => password
    "receiver2" => "password2"
];

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple validation (check if all fields are filled)
    if (empty($role) || empty($username) || empty($password)) {
        echo "Please fill in all fields.";
        exit;
    }

    // Authenticate user based on role
    if ($role == 'donor') {
        // Check if username exists and password is correct for donor
        if (isset($valid_donors[$username]) && $valid_donors[$username] == $password) {
            // Set session variable for donor
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'donor';
            echo "Donor login successful! Welcome, $username.";
            // Redirect to a donor dashboard (for example)
            header("Location: donor_dashboard.php");
            exit;
        } else {
            echo "Invalid username or password for Donor.";
        }
    } elseif ($role == 'receiver') {
        // Check if username exists and password is correct for receiver
        if (isset($valid_receivers[$username]) && $valid_receivers[$username] == $password) {
            // Set session variable for receiver
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'receiver';
            echo "Receiver login successful! Welcome, $username.";
            // Redirect to a receiver dashboard (for example)
            header("Location: receiver_dashboard.php");
            exit;
        } else {
            echo "Invalid username or password for Receiver.";
        }
    } else {
        echo "Invalid role selected.";
    }
}
?>

