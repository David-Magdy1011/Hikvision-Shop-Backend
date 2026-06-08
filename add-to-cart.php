<?php
// بدء الـ Session لتخزين منتجات السلة للمستخدم الحالي
session_start();
header("Content-Type: application/json");

// استقبال البيانات المرسلة من الـ JavaScript (بصيغة JSON)
$input = json_decode(file_get_contents("php://input"), true);

if (isset($input['product_id'])) {
    $p_id = intval($input['product_id']);
    $qty = isset($input['quantity']) ? intval($input['quantity']) : 1;

    // لو السلة مش موجودة أصلاً في الـ Session، بنعملها مصفوفة فاضية
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // لو المنتج موجود قبل كده في السلة، بنزود الكمية، لو مش موجود بنضيفه
    if (isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id] += $qty;
    } else {
        $_SESSION['cart'][$p_id] = $qty;
    }

    // حساب إجمالي عدد القطع في السلة حالياً لتحديث العداد في الـ Header
    $total_items = array_sum($_SESSION['cart']);

    // الرد بنجاح وإرسال العداد الجديد
    echo json_encode([
        "success" => true,
        "message" => "تم إضافة المنتج للسلة بنجاح!",
        "cart_count" => $total_items
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "بيانات المنتج غير مكتملة."
    ]);
}
?>