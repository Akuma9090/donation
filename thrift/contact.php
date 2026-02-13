<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$servername = "localhost";
$username = "root";    // default XAMPP username
$password = "";        // default XAMPP password
$dbname = "thriftify";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ----------------------
// PROCESS FORM DATA
// ----------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Escape user input
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into database
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {

        // ----------------------
        // SEND EMAIL TO ADMIN
        // ----------------------
        $to = "admin@thriftify.com";      // replace with your email
        $subject = "New Contact Form Message";
        $body = "You have received a new message from your website contact form.\n\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Message:\n$message\n";

        $headers = "From: $email";  // user email as sender

        // Send email
        mail($to, $subject, $body, $headers);

        // ----------------------
        // SHOW MESSAGE SENT PAGE
        // ----------------------
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>Message Sent — Thriftify</title>
            <link rel='stylesheet' href='style.css'>
        </head>
        <body>

        <header class='header'>
            <div class='logo'><strong>SmileFund</strong></div>
            <nav>
                <a href='index.html'>Home</a>
                <a href='collection.php'>Collection</a>
                <a href='about.html'>About</a>
                <a href='contact.html'>Contact</a>
                
                
            </nav>
        </header>

        <section class='contact-page'>
            <h1>Message Sent Successfully!</h1>
            <p>Thank you, $name. We have received your message and will get back to you soon.</p>
            <a href='contact.html' class='btn pulse'>Back to Contact</a>
        </section>

        <footer class='footer'>
            <p>© 2026 Thriftify</p>
        </footer>

        </body>
        </html>
        ";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>
