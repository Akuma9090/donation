<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thriftify";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ----------------------
// FETCH DYNAMIC ITEMS
// ----------------------
$result = $conn->query("SELECT * FROM thrift_items ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Collection — Thriftify</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo"><strong>SmileFund</strong></div>
    <nav>
        <strong>
            <a href="index.html">Home</a>
            <a href="collection.php">Collection</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>
            <a href="login.html" class="login-link">Login</a>
        </strong>
    </nav>
</header>

<section class="page-title">
    <h1>Curated Collection</h1>
    <p>Handpicked thrift pieces with timeless appeal</p>
</section>

<section class="collection-grid">

    <!-- ---------- EXISTING STATIC ITEMS ---------- -->
    <div class="product-card fade-card">
        <img src="image/item1.jpg" alt="Vintage Denim Jacket">
        <div class="overlay">
            <h3>Vintage Denim Jacket</h3>
            
        </div>
    </div>

    <div class="product-card fade-card">
        <img src="image/item2.jpg" alt="Classic Wool Coat">
        <div class="overlay">
            <h3>Classic Wool Coat</h3>
            
        </div>
    </div>

    <div class="product-card fade-card">
        <img src="image/item3.jpg" alt="Retro Graphic Tee">
        <div class="overlay">
            <h3>Retro Graphic Tee</h3>
           
        </div>
    </div>

    <div class="product-card fade-card">
        <img src="image/item4.jpg" alt="Leather Shoulder Bag">
        <div class="overlay">
            <h3>Leather Shoulder Bag</h3>
            
        </div>
    </div>

    <!-- ---------- DYNAMIC ITEMS FROM ADMIN DASHBOARD ---------- -->
    <?php
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){ ?>
            <div class="product-card fade-card">
                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <div class="overlay">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <span>₹<?php echo htmlspecialchars($row['price']); ?></span>
                </div>
            </div>
    <?php 
        }
    }
    ?>

</section>

<footer class="footer">
    <p>© 2026 Thriftify — Curated Sustainable Style</p>
</footer>

<script>
// Fade-in cards on scroll
const cards = document.querySelectorAll('.fade-card');

function fadeCards() {
    const triggerBottom = window.innerHeight * 0.85;

    cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;

        if(cardTop < triggerBottom) {
            card.classList.add('show');
        }
    });
}

window.addEventListener('scroll', fadeCards);
window.addEventListener('load', fadeCards);
</script>

</body>
</html>
