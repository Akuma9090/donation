<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.html");
    exit();
}

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thriftify";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get item ID from URL
if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch item data
$result = $conn->query("SELECT * FROM thrift_items WHERE id=$id LIMIT 1");
if($result->num_rows != 1) {
    echo "Item not found!";
    exit();
}

$item = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_item'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $image = $conn->real_escape_string($_POST['image']);

    $conn->query("UPDATE thrift_items SET name='$name', description='$desc', price='$price', image='$image' WHERE id=$id");

    echo "<script>alert('Item updated successfully!'); window.location.href='dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item — SmileFund Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .edit-container { max-width: 600px; margin: 50px auto; padding: 30px; background: #FFFFE3; border-radius: 15px; }
        h2 { text-align: center; margin-bottom: 20px; color: #6D8196; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #6D8196; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; background: #6D8196; color: #FFFFE3; cursor: pointer; }
        .btn:hover { background: #555e6c; }
    </style>
</head>
<body>

<header class="header">
    <div class="logo"><strong>SmileFund</strong></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="edit-container">
    <h2>Edit Item</h2>
    <form method="POST" action="">
        <label>Item Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="5" required><?php echo htmlspecialchars($item['description']); ?></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required>

        <label>Image URL</label>
        <input type="text" name="image" value="<?php echo htmlspecialchars($item['image']); ?>" required>

        <button type="submit" name="update_item" class="btn">Update Item</button>
    </form>
</div>

</body>
</html>
