<?php
    $conn->set_charset("utf8mb4");
// 1. الاتصال بقاعدة البيانات اللي عملتيها في XAMPP

$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// 2. أمر سحري بيجيب المنتجات من الجدول اللي في الصورة
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// 3. لو الجدول جواه منتجات، اعرضيها بتصميم الـ HTML الشيك بتاعك
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        ?>
        <div class="product-item">
            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['product_name']; ?>">
            
            <h3><?php echo $row['product_name']; ?></h3>
            
            <div class="price"><?php echo $row['price']; ?> EGP</div>
            
            <button onclick="addToCart('<?php echo $row['product_name']; ?>', <?php echo $row['price']; ?>, '<?php echo $row['image']; ?>')">
                Add to Cart 🛒
            </button>
        </div>
        <?php
    }
} else {
    echo "<p>لا توجد منتجات معروضة حالياً.</p>";
}

$conn->close();
?>