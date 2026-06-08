<?php
// إعلام المتصفح إن البيانات الخارجة هي بصيغة JSON بالترميز العالمي UTF-8
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); 

// 1. الاتصال بقاعدة البيانات الحقيقية بتاعتك
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");

// التأكد من أن الاتصال شغال بدون مشاكل
if ($conn->connect_error) {
    echo json_encode(["error" => "فشل الاتصال بقاعدة البيانات: " . $conn->connect_error]);
    exit();
}

// تعيين ترميز الاتصال ليدعم اللغة العربية بشكل سليم
$conn->set_charset("utf8");

// 2. جلب المنتجات من جدول products في السيكول
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

$products = [];

// 3. تحويل البيانات الحقيقية من السيكول إلى مصفوفة (Array)
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = [
            "id" => intval($row['id']),
            "name" => $row['product_name'], // اسم العمود في قاعدتك
            "price" => $row['price'] . " EGP", // السعر الحقيقي ومعه العملة
            "image" => "images/" . $row['image'] // مسار الصورة الحقيقي من السيكول
        ];
    }
}

// 4. تحويل المصفوفة الحقيقية بصيغة JSON وطباعتها
echo json_encode($products, JSON_UNESCAPED_UNICODE);

$conn->close();
?>