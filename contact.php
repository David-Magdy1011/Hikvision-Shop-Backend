<!DOCTYPE html>
<html>
<head>
  <title>Contact</title>
  <link rel="stylesheet" href="style.css">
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
      <a href="cart.php" class="cart-nav-link" style="color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
        🛒 Cart (<span class="cart-count-span" style="color: inherit; font-weight: bold;">0</span>)
      </a>
    </div>
</div>

<div class="contact-wrapper">
    <div class="contact-container">
      <div class="contact-card">
        <img src="images/free-location-icon-2955-thumb.png" alt="Location">
        <h3>Hasnen Dosoky ST. - ElMaadi – Cairo</h3>
      </div>

      <div class="contact-card">
        <img src="images/tl.webp" alt="Email">
        <h3>abosefyn56@gmail.com</h3>
      </div>

      <div class="contact-card">
        <img src="images/Phone_icon.png" alt="Phone">
        <h3>01285465805</h3>
      </div>
    </div>

    <div class="connect-page">
      <input placeholder="Your Name..." />
      <input placeholder="Your Email..." />
      <input placeholder="Phone Number..." />
      <input placeholder="Bussines Name..." />
      <input placeholder="Category..." />
      <textarea placeholder="Your message"></textarea>
      <button>Send Message</button>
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