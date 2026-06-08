<?php
// إظهار الأخطاء للمساعدة في التطوير
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. استقبال البيانات من الرابط
$action   = $_GET['action'] ?? '';
$order_id = intval($_GET['order_id'] ?? 0);
$phone    = $conn->real_escape_string($_GET['phone'] ?? '');

// جلب أحدث طلب لو الـ id مش مبعوث
if ($order_id == 0) {
    $res = $conn->query("SELECT order_id, customer_id FROM orders ORDER BY order_id DESC LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $last_order = $res->fetch_assoc();
        $order_id = $last_order['order_id'];
        
        if (empty($phone)) {
            $cust_res = $conn->query("SELECT phone FROM customers WHERE id = (SELECT customer_id FROM orders WHERE order_id = $order_id) LIMIT 1");
            if ($cust_res && $cust_res->num_rows > 0) {
                $cust_row = $cust_res->fetch_assoc();
                $phone = $cust_row['phone'];
            }
        }
    }
}

// 3. التحديث بكلمات الأدمن الأصلية حتى يقرأها الآدمن بنجاح 🎯
if ($order_id > 0) {
    if ($action == 'confirm') {
        // بنسجلها 'مؤكد' عشان الأدمن يفهمها
        $conn->query("UPDATE orders SET status = 'مؤكد' WHERE order_id = $order_id");
        $conn->close();
        
        header("Location: invoice.php?phone=" . urlencode($phone) . "&print=1");
        exit();
        
    } elseif ($action == 'cancel') {
        // بنسجلها 'ملغي' عشان الأدمن يفهمها
        $conn->query("UPDATE orders SET status = 'ملغي' WHERE order_id = $order_id");
        $conn->close();
        
        header("Location: invoice.php?phone=" . urlencode($phone));
        exit();
    }
}

header("Location: products.php");
exit();
?>