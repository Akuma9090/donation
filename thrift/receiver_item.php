<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "thriftify");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the item ID
    $item_id = $_POST['item_id'];

    // Update the status to 'Donated'
    $sql = "UPDATE donated_items SET status = 'Donated' WHERE id = $item_id";
    if ($conn->query($sql) === TRUE) {
        echo "You have successfully received the item.";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
