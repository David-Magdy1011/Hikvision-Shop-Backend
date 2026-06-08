<?php
// إجبار كل شيء على الترميز العربي
header('Content-Type: text/html; charset=utf-8');
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");

// هذا هو الجزء الذي يحل المشكلة - يُكتب هكذا بالضبط
$conn->query("SET NAMES 'utf8mb4'");
$conn->query("SET CHARACTER SET utf8mb4");
$conn->query("SET SESSION collation_connection = 'utf8mb4_unicode_ci'");
?>
<!doctype html>
<html lang="ar" dir="ltr"> <head>
  <meta charset="UTF-8"> <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <title>لوحة التحكم</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  
  <div class="header oswald-class">
    <div class="header-left">
      <div class="menu-icon" onclick="toggleMenu()">
        ☰
      </div>
      <img class="logo" src="images/Hikvision-Logo.wine.png" alt="Logo">
    </div>
    
    <div class="header-links">
      <a href="index.php">Home</a>
      <a href="products.php">Product</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php" class="cart-nav-link">
        🛒 Cart (<span class="cart-count-span">0</span>)
      </a>
    </div>
  </div>


  <div id="HOME">
    <div class="hero-title">
      <h2>Welcome To Hikvision</h2>
      <h1>Security Systems</h1>
    </div>
    <div class="hero-box">
      <div class="hero-text">
        <p>
          Hikvision is committed to serving various industries through its cutting-edge technologies of machine perception, artificial intelligence, and big data, leading the future of AIoT: through comprehensive machine perception technologies, we aim to help people better connect with the world around them; with a wealth of intelligent products, we strive to identify and satisfy diverse demands by delivering intelligence at your fingertips; through innovative AIoT applications, we are dedicated to empowering every individual to enjoy a better future by building an intelligent world that is more convenient, efficient and secure.
        </p>
      </div>
      <div class="hero-image">
        <img src="images/51ctdk6RR6L.jpg" alt="Hero Image" />
      </div>
    </div>
  </div>

  <div class="Landing-Page-search">
    <input
      type="text"
      id="searchInput"
      placeholder="Search..."
      onkeyup="searchPage()" />
      <button onclick="searchPage()">SEARCH</button>
    </div>
  <div id="searchResults" class="search-results"></div>
  <div class="product-container" id="homeProducts"></div> 
  <div id="contact" class="contact-container"></div>
   <div id="dynamic-products-section" style="text-align: center; margin: 40px 0;">
    <h2 style="font-family: 'Oswald', sans-serif;">OUR FEATURED PRODUCTS</h2>
    <div id="products-wrapper">
        <p>Loading...</p>
    </div>
</div>
  <footer class="footer">
    <div class="footer-content">
      <h3>Hikvision</h3>
      <p>Security Systems</p>
    </div>
    <div class="footer-links">
      <a href="index.php">About</a>
      <a href="products.php">Product</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php" class="cart-nav-link">
        🛒 Cart (<span class="cart-count-span">0</span>)
      </a>
    </div>
    <p class="copy">© 2026 All Rights Reserved</p>
  </footer>

<script src="script.js"></script>

</body>
</html>