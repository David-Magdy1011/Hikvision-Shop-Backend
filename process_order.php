<?php
// إظهار الأخطاء للمساعدة في التطوير والتطمين
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");

// 🌟 خطوة أساسية عشان أسماء العملاء بالعربي تتخزن صح ومتبوظش في السيكول
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. استقبال وتأمين البيانات من صفحة السلة (تجنباً لأي رموز خبيثة)
$customer_name   = $conn->real_escape_string($_POST['customer_name'] ?? '');
$phone_number    = $conn->real_escape_string($_POST['phone_number'] ?? '');
$order_date      = $conn->real_escape_string($_POST['order_date'] ?? '');
$total_price     = $conn->real_escape_string($_POST['total_price'] ?? 0);
$products_details = $conn->real_escape_string($_POST['products_details'] ?? '');

// 3. التأكد من وجود العميل أو تسجيله
$check_customer = $conn->query("SELECT id FROM customers WHERE phone = '$phone_number'");

if ($check_customer && $check_customer->num_rows > 0) {
    $customer_row = $check_customer->fetch_assoc();
    $customer_id = $customer_row['id'];
} else {
    $conn->query("INSERT INTO customers (name, phone) VALUES ('$customer_name', '$phone_number')");
    $customer_id = $conn->insert_id;
}

// 4. تسجيل الطلب في جدول orders الجديد مع إدراج حالة "قيد الانتظار" 🌟
$insert_order = $conn->query("INSERT INTO orders (customer_id, products, total, order_date, status) 
                              VALUES ('$customer_id', '$products_details', '$total_price', '$order_date', 'قيد الانتظار')");

if ($insert_order) {
    // التحويل لصفحة الفاتورة بنجاح
    header("Location: invoice.php?phone=" . urlencode($phone_number));
    exit(); // يفضل وضع exit بعد الهيدر لضمان توقف السكريبت فوراً
} else {
    die("خطأ في السيكول: " . $conn->error);
}

$conn->close();
?>