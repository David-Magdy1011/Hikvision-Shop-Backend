<?php
header('Content-Type: application/json; charset=utf-8');
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");$conn->set_charset("utf8mb4");

// استخدمنا product_name بدل name
// اتأكدي إنك زودتي 'id' هنا
$query = "SELECT id, product_name, price, image FROM products ORDER BY RAND() ";$result = $conn->query($query);
$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
$conn->close();
?>