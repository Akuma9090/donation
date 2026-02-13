<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin-login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thriftify";

$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Add item
if(isset($_POST['add_item'])){
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $image = $conn->real_escape_string($_POST['image']);
    $conn->query("INSERT INTO thrift_items (name, description, price, image) VALUES ('$name','$desc','$price','$image')");
}

// Delete item
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM thrift_items WHERE id=$id");
}

$result = $conn->query("SELECT * FROM thrift_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard — SmileFund</title>
<link rel="stylesheet" href="../style.css">
<style>
body { font-family: Arial, sans-serif; background:#FFFFE3; }
header.header { display:flex; justify-content:space-between; padding:15px 50px; background:#6D8196; color:#FFFFE3; align-items:center; }
header .logo { font-size:24px; font-weight:bold; }
header nav a { margin-left:20px; color:#FFFFE3; text-decoration:none; font-weight:bold; }
header nav a:hover { text-decoration:underline; }
.dashboard-container { padding: 40px; max-width:1000px; margin:auto; }
h1 { text-align:center; margin-bottom:40px; color:#6D8196; }
table { width:100%; border-collapse:collapse; margin-bottom:30px; }
th, td { border:1px solid #CBCBCB; padding:12px; text-align:left; }
th { background:#6D8196; color:#FFFFE3; }
tr:nth-child(even) { background:#FFFFE3; }
.btn { padding:8px 15px; border-radius:8px; border:none; cursor:pointer; color:#FFFFE3; background:#6D8196; text-decoration:none; margin-right:5px;}
.btn:hover { background:#555e6c; }
.form-box { background:#FFFFE3; padding:20px; border-radius:15px; margin-bottom:30px; box-shadow:0 0 15px rgba(0,0,0,0.1);}
input, textarea { width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #6D8196; }
img { border-radius:8px; }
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


<div class="dashboard-container">
<h1>Admin Dashboard</h1>

<div class="form-box">
<h3>Add New Item</h3>
<form method="POST" action="">
<input type="text" name="name" placeholder="Item Name" required>
<textarea name="description" placeholder="Description" required></textarea>
<input type="number" step="0.01" name="price" placeholder="Price" required>
<input type="text" name="image" placeholder="Image URL" required>
<button type="submit" name="add_item" class="btn">Add Item</button>
</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Price</th>
<th>Image</th>
<th>Action</th>
</tr>
<?php if($result->num_rows>0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>
<td><?php echo $row['price']; ?></td>
<td><img src="<?php echo $row['image']; ?>" style="height:50px;"></td>
<td>
<a href="edit-item.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
<a href="dashboard.php?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Delete this item?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">No items found.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
