<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Database connection (using 'thriftify' database)
$conn = new mysqli('localhost', 'root', '', 'thriftify');  // Change to 'thriftify'

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle "Receive" item
$success_message = "";
if (isset($_GET['receive_item_id'])) {
    $item_id = $_GET['receive_item_id'];
    $user_id = $_SESSION['user_id'];

    // Update the item to mark it as received
    $sql = "UPDATE donated_items SET received = 1 WHERE id = ? AND user_id != ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $item_id, $user_id);
    if ($stmt->execute()) {
        $success_message = "Item received successfully!"; // Set success message
    } else {
        $success_message = "Error receiving item.";
    }
    $stmt->close();
}

// Fetch donated items from the database (excluding already received items)
$sql = "SELECT * FROM donated_items WHERE received = 0";  // Only show items that are not received yet
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Montserrat:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .dashboard-container {
            background-color: #fff;
            padding: 40px;
            width: 100%;
            max-width: 800px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease-in-out;
            overflow-y: auto;
            height: 80%;
        }

        .dashboard-container:hover {
            transform: scale(1.02);
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 30px;
            margin-bottom: 20px;
            color: #333;
        }

        .donated-item {
            background-color: #fafafa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: left;
            transition: transform 0.3s ease;
        }

        .donated-item:hover {
            transform: scale(1.02);
        }

        .donated-item img {
            max-width: 200px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .donated-item p {
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }

        .donated-item .user-info {
            font-size: 16px;
            color: #888;
        }

        .no-items {
            font-size: 18px;
            color: #f44336;
            margin-top: 20px;
        }

        .receive-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 16px;
        }

        .receive-button:hover {
            background-color: #45a049;
        }

        /* Stylish Success Message */
        .success-message {
            background-color: #4CAF50;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            font-size: 18px;
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            opacity: 0;
            animation: fadeInOut 5s forwards;
        }

        @keyframes fadeInOut {
            0% {
                opacity: 0;
                top: 10%;
            }
            30% {
                opacity: 1;
                top: 10%;
            }
            90% {
                opacity: 1;
                top: 10%;
            }
            100% {
                opacity: 0;
                top: 10%;
            }
        }

    </style>
</head>
<body>

<!-- Success Message -->
<?php if ($success_message): ?>
    <div class="success-message">
        <?php echo $success_message; ?>
    </div>
<?php endif; ?>

<div class="dashboard-container">
    <h2>Available Donated Items</h2>

    <?php
    if ($result->num_rows > 0) {
        // Display donated items
        while ($row = $result->fetch_assoc()) {
            echo "<div class='donated-item'>";
            
            // Display the image if it exists
            if (!empty($row['item_image'])) {
                echo "<img src='" . htmlspecialchars($row['item_image']) . "' alt='Item Image'>";
            }
            
            // Display the item description
            echo "<p>" . htmlspecialchars($row['item_description']) . "</p>";
            
            // Display the user information (donor)
            echo "<p class='user-info'>Donated by: User ID " . htmlspecialchars($row['user_id']) . "</p>";

            // Display the "Receive" button
            echo "<a href='?receive_item_id=" . $row['id'] . "' class='receive-button'>Receive Item</a>";

            echo "</div>";
        }
    } else {
        echo "<p class='no-items'>No donated items available at the moment.</p>";
    }
    ?>

</div>

</body>
</html>
