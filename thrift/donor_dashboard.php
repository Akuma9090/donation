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

// Insert donation item logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_description = $_POST['item_description'];
    $image_path = '';  // Default if no image is uploaded

    // Check if an image is uploaded
    if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] == 0) {
        $image_name = $_FILES['item_image']['name'];
        $image_tmp_name = $_FILES['item_image']['tmp_name'];
        $image_size = $_FILES['item_image']['size'];
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        
        // Allowed file extensions
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        // Check if the uploaded file is an allowed image type
        if (in_array($image_ext, $allowed_ext) && $image_size <= 5000000) { // 5MB limit
            $image_new_name = uniqid('', true) . '.' . $image_ext;
            $image_dir = 'uploads/images/';
            
            // Ensure the upload directory exists
            if (!is_dir($image_dir)) {
                mkdir($image_dir, 0777, true);
            }

            // Move the uploaded image to the designated folder
            if (move_uploaded_file($image_tmp_name, $image_dir . $image_new_name)) {
                $image_path = $image_dir . $image_new_name; // Save the image path to the database
            } else {
                echo "Error uploading image!";
            }
        } else {
            echo "Invalid image type or size!";
        }
    }

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO donated_items (item_description, item_image, user_id) VALUES (?, ?, ?)");

    // Check if the prepare() function succeeded
    if (!$stmt) {
        die("SQL preparation failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssi", $item_description, $image_path, $_SESSION['user_id']);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        echo "Item donated successfully!";
    } else {
        echo "Error donating item: " . $stmt->error;
    }
    $stmt->close();
}  // <-- Close the 'if' block for POST request

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard</title>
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
        }

        .form-container {
            background-color: #fff;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .form-container:hover {
            transform: scale(1.02);
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border 0.3s;
        }

        textarea {
            resize: vertical;
            height: 120px;
        }

        input[type="file"]:focus,
        textarea:focus {
            border-color: #4CAF50;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .error {
            color: red;
            font-size: 14px;
        }

    </style>
</head>
<body>

<div class="form-container">
    <h2>Donate an Item</h2>

    <form method="POST" action="donor_dashboard.php" enctype="multipart/form-data">
         <!-- Image Upload -->
        <input type="file" name="item_image" accept="image/*" required><br>
        
        <!-- Description Field -->
        <textarea name="item_description" placeholder="Item Description" required></textarea><br>
        
       
        
        <input type="submit" value="Donate Item">
    </form>
</div>

</body>
</html>
