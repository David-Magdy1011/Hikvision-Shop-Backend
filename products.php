<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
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
      <a href="cart.php" class="cart-nav-link">
        🛒 Cart (<span class="cart-count-span">0</span>)
      </a>
    </div>
  </div>

<h1 class="products-title">
  Products
</h1>

<div id="products" class="product-container">
    <?php
    // 1. تحديد رابط الـ API الخاص بك
    $apiUrl = "https://hikvision.rf.gd/api-products.php";

    // 2. جلب البيانات النصية (JSON) من الـ API
    $jsonData = @file_get_contents($apiUrl);

    // 3. تحويل نص الـ JSON إلى مصفوفة PHP (Array)
    $productsList = json_decode($jsonData, true);

    // 4. عرض المنتجات لو الـ API رجع بيانات بنجاح
    if (!empty($productsList)) {
        foreach ($productsList as $product) {
            
            // تجهيز البيانات وتنظيفها لتطابق نظامك القديم
            $p_id = intval($product['id']);
            $p_name = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
            
            // تنظيف السعر من كلمة EGP والفاصلة ليصبح رقماً نقياً عشان الـ JavaScript ميعملش Error
            $p_price = floatval(str_replace(['EGP', ',', ' '], '', $product['price']));
            
            // التأكد من مسار الصورة (لو الـ API كاتب images/camera.jpg وإنت كاتبها في الـ HTML مسبقاً، بنشيل التكرار)
            $p_image = htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8');
            if (strpos($p_image, 'images/') === 0) {
                $p_image = substr($p_image, 7); // حذف كلمة images/ من البداية
            }
            ?>
            
            <div class="card">
                <img src="images/<?php echo $p_image; ?>" alt="<?php echo $p_name; ?>">
                <h3><?php echo $p_name; ?></h3>
                <p class="price">Price: <?php echo $p_price; ?> EGP</p>

                <div class="quantity-control">
                  <button onclick="changeQtyInDOM(<?php echo $p_id; ?>, -1)">-</button>
                  <span id="qty-<?php echo $p_id; ?>">0</span>
                  <button onclick="changeQtyInDOM(<?php echo $p_id; ?>, 1)">+</button>
                </div>

                <button class="add-to-cart-btn" onclick="addToCart('<?php echo $p_name; ?>', <?php echo $p_price; ?>, '<?php echo $p_image; ?>', <?php echo $p_id; ?>)">
                    Add to Cart 🛒
                </button>
            </div>

            <?php
        }
    } else {
        echo "<p style='text-align: center; width: 100%; color: #666;'>لا توجد منتجات متاحة حالياً من الـ API.</p>";
    }
    ?>
</div>

<script src="script.js"></script>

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
</body>
</html>