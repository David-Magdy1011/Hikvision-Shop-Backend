<?php
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

$action = $_GET['action'] ?? '';
$products = [];

if ($action == 'random') {
    // جلب 3 منتجات عشوائية لتبديلها تلقائياً
    $query = "SELECT name, price, image FROM products ORDER BY RAND() LIMIT 3";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
} 
elseif ($action == 'search') {
    // كود البحث الذكي جوه قاعدة البيانات
    $search_query = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';
    $query = "SELECT name, price, image FROM products WHERE name LIKE '%$search_query%' OR description LIKE '%$search_query%'";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
}

echo json_encode($products);
$conn->close();
?>