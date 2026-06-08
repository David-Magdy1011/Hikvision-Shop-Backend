<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Hik</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body { 
            font-family: "Oswald", sans-serif; 
            padding: 40px; 
            background-color: #f5f5f5; 
            color: #333;
            margin: 0;
        }
        .cart-container { 
            max-width: 900px; 
            margin: 40px auto; 
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: black;
            border-bottom: 3px solid red;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .cart-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #ddd; 
            padding: 15px 0; 
        }
        .cart-item img { 
            width: 90px; 
            height: 90px;
            object-fit: cover;
            border-radius: 8px; 
        }
        .item-details {
            flex: 1;
            margin-left: 20px;
        }
        .item-details h3 {
            margin: 0 0 5px 0;
            color: #111;
        }
        .item-details p {
            margin: 0;
            color: #666;
        }
        .item-actions {
            text-align: right;
        }
        .item-price {
            font-weight: bold;
            color: red;
            font-size: 1.2rem;
            white-space: nowrap;
        }
        .total-price { 
            text-align: right; 
            font-size: 1.6rem; 
            margin-top: 30px; 
            font-weight: bold;
            color: black; 
        }
        .total-price span {
            color: red;
        }
        .cart-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .clear-btn { 
            background-color: black; 
            color: white; 
            border: none; 
            padding: 12px 25px; 
            cursor: pointer; 
            border-radius: 20px; 
            font-weight: bold;
            transition: 0.3s;
        }
        .clear-btn:hover { 
            background-color: red; 
        }
        .back-btn { 
            background-color: white; 
            color: black; 
            border: 2px solid black;
            padding: 12px 25px; 
            text-decoration: none; 
            border-radius: 20px; 
            font-weight: bold;
            transition: 0.3s;
        }
        .back-btn:hover {
            background-color: black;
            color: white;
        }
        .delete-btn {
            background: none;
            border: none;
            color: red;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 5px;
        }
        .empty-message {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin: 40px 0;
        }

        /* 💳 ستايل شيك جداً لفورمة بيانات الدفع والعميل */
        .checkout-section {
            max-width: 500px;
            margin: 40px auto 0 auto;
            padding: 25px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #eee;
            display: none; /* مخفية وبتظهر بس بالزرار */
            direction: rtl;
        }
        .checkout-section h2 { text-align: center; color: black; border-bottom: 2px solid red; padding-bottom: 8px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; text-align: right; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 1.1rem; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-family: sans-serif; }
        .btn-submit { width: 100%; background: #28a745; color: white; border: none; padding: 14px; font-size: 1.2rem; font-weight: bold; border-radius: 25px; cursor: pointer; transition: 0.3s; margin-top: 10px; font-family: "Oswald", sans-serif; }
        .btn-submit:hover { background: red; }
        .checkout-trigger-btn { background-color: #28a745; color: white; border: none; padding: 12px 25px; cursor: pointer; border-radius: 20px; font-weight: bold; transition: 0.3s; }
        .checkout-trigger-btn:hover { background-color: #218838; }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .cart-container { padding: 15px; margin-top: 20px; }
            .cart-item { flex-direction: column; align-items: center; text-align: center; gap: 10px; }
            .item-details { margin-left: 0; }
            .item-actions { text-align: center; }
            .cart-buttons { flex-direction: column; gap: 15px; }
            .back-btn, .clear-btn, .checkout-trigger-btn { text-align: center; width: 100%; box-sizing: border-box; }
        }
    </style>
</head>
<body>

 <div class="header oswald-class">
    <div class="header-left">
      <div class="menu-icon" onclick="toggleMenu()"> ☰ </div>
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

<div class="cart-container">
    <h1>Shopping Cart 🛒</h1>
    
    <div id="cart-items-list"></div>

    <div class="total-price">
        Total Price: <span id="cart-total-price">0</span> EGP
    </div>

    <div class="cart-buttons">
        <a href="products.php" class="back-btn">⬅ Continue Shopping</a>
        <button id="pay-btn" class="checkout-trigger-btn" onclick="showCheckoutForm()">Proceed to Checkout 💳</button>
        <button class="clear-btn" onclick="clearCart()">Clear Cart 🗑️</button>
    </div>
</div>

<div id="checkout-form" class="checkout-section">
    <h2>بيانات شحن الطلب</h2>
    <form action="process_order.php" method="POST" onsubmit="prepareCartData()">
        <div class="form-group">
            <label>الاسم بالكامل:</label>
            <input type="text" name="customer_name" required placeholder="اكتب اسمك الثلاثي">
        </div>
        <div class="form-group">
            <label>رقم التليفون:</label>
            <input type="tel" name="phone_number" required placeholder="اكتب رقم تليفونك النشط">
        </div>
        <div class="form-group">
            <label>تاريخ الاستلام المفضّل:</label>
            <input type="date" name="order_date" required value="<?php echo date('Y-m-d'); ?>">
        </div>
        
        <input type="hidden" id="hidden-total" name="total_price" value="0">
        <input type="hidden" id="hidden-products" name="products_details" value="">

        <button type="submit" class="btn-submit">تأكيد الطلب وطباعة الفاتورة 📄</button>
    </form>
</div>

<script>
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function renderCartPage() {
        const listContainer = document.getElementById("cart-items-list");
        const totalContainer = document.getElementById("cart-total-price");
        const payBtn = document.getElementById("pay-btn");
        
        if (!listContainer || !totalContainer) return;
        listContainer.innerHTML = "";
        
        if (cart.length === 0) {
            listContainer.innerHTML = "<p class='empty-message'>Your cart is currently empty.</p>";
            totalContainer.innerText = "0";
            if(payBtn) payBtn.style.display = "none"; // إخفاء زرار الدفع لو السلة فضيت
            updateCartCountHeader(); 
            return;
        }

        if(payBtn) payBtn.style.display = "block";
        let totalPrice = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            totalPrice += itemTotal;

            listContainer.innerHTML += `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}">
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <p>Price: ${item.price} EGP | Quantity: ${item.quantity}</p>
                    </div>
                    <div class="item-actions">
                        <div class="item-price">${itemTotal} EGP</div>
                        <button class="delete-btn" onclick="removeFromCart(${index})">Remove ❌</button>
                    </div>
                </div>
            `;
        });

        totalContainer.innerText = totalPrice;
        updateCartCountHeader(); 
    }

    // 🌟 التعديل السحري: الدالة دي دلوقتي بتلف على كل الكلاسات وتحدث العداد فوق وتحت معاً
    function updateCartCountHeader() {
        const cartSpans = document.querySelectorAll(".cart-count-span");
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartSpans.forEach(span => {
            span.innerText = totalItems;
        });
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCartPage();
    }

    function clearCart() {
        if (confirm("Are you sure you want to clear your cart?")) {
            cart = [];
            localStorage.removeItem("cart");
            renderCartPage();
            document.getElementById("checkout-form").style.display = "none";
        }
    }

    // دالة إظهار وإخفاء القائمة للموبايل
    function toggleMenu() {
        const menu = document.querySelector(".header-links");
        if (menu) menu.classList.toggle("active");
    }

    // دالة إظهار فورمة البيانات عند الضغط على زرار الدفع
    function showCheckoutForm() {
        const formSection = document.getElementById("checkout-form");
        if (formSection) {
            formSection.style.display = "block";
            formSection.scrollIntoView({ behavior: 'smooth' }); // نزول انسيابي شيك للفورمة
        }
    }

    // تجميع الحساب الإجمالي وأسماء المنتجات لبعثها إلى السيكول
    function prepareCartData() {
        let total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        let productsString = cart.map(item => `${item.name} (Qty: ${item.quantity})`).join(", ");
        
        document.getElementById("hidden-total").value = total;
        document.getElementById("hidden-products").value = productsString;
    }

    window.onload = function() {
        renderCartPage();
    };
</script>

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