<?php
// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// 2. جلب رقم التليفون وتأمينه
$phone = $conn->real_escape_string($_GET['phone'] ?? '');

// 3. جلب بيانات العميل وأحدث طلب له 
$query = "SELECT c.name, c.phone, o.products, o.total, o.order_date, o.order_id, o.status 
          FROM customers c 
          JOIN orders o ON c.id = o.customer_id 
          WHERE c.phone = '$phone' 
          ORDER BY o.order_id DESC LIMIT 1";

$result = $conn->query($query);
$order = $result->fetch_assoc();

if (!$order) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>عذراً، لم يتم العثور على تفاصيل هذا الطلب.</div>");
}

$order_status = trim($order['status'] ?? '');
if(empty($order_status)) { $order_status = 'قيد الانتظار'; }

// فحص راية الطباعة التلقائية
$trigger_print = isset($_GET['print']) && $_GET['print'] == '1';
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة رقم #<?php echo $order['order_id']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #e50914; 
            --dark-text: #222;
            --border-color: #000000; 
        }

        body { 
            font-family: 'Cairo', sans-serif; 
            background-color: #fff; 
            margin: 0;
            padding: 10px;
            direction: rtl; 
            text-align: right;
        }

        .invoice-card { 
            max-width: 550px; 
            margin: auto; 
            background: white; 
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
        }

        .invoice-header { 
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .brand-info h1 { margin: 0; font-size: 1.5rem; color: var(--primary-color); }
        .brand-info p { margin: 2px 0 0 0; color: #555; font-size: 0.8rem; }

        .invoice-title { text-align: left; }
        .invoice-title h2 { margin: 0; color: var(--dark-text); font-size: 1.2rem; }
        .invoice-title p { margin: 2px 0 0 0; color: #555; font-size: 0.8rem; }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
        }
        .info-section p { margin: 3px 0; }

        .items-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            font-size: 0.85rem;
        }

        .items-table th {
            background-color: #f5f5f5;
            color: var(--dark-text);
            font-weight: bold;
            padding: 8px;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .items-table td { 
            padding: 10px 8px; 
            border: 1px solid var(--border-color); 
            text-align: center;
            color: #000;
        }

        .items-table td.product-name { text-align: right; font-weight: bold; }

        .total-wrapper { margin-top: 15px; display: flex; justify-content: flex-start; }

        .total-box {
            font-size: 1rem;
            font-weight: bold;
            border: 2px solid #000;
            padding: 6px 15px;
            background: #fff;
            border-radius: 2px;
        }
        .total-box span { color: var(--primary-color); margin-right: 5px; }

        .invoice-actions { 
            text-align: center; 
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            font-family: 'Cairo', sans-serif;
            padding: 8px 20px; 
            font-size: 0.85rem; 
            font-weight: bold; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
        }
        .btn-confirm { background: #28a745; color: white; border: none; }
        .btn-cancel { background: #dc3545; color: white; border: none; }
        .btn-print { background: var(--primary-color); color: white; border: none; }
        .btn-home { background: #000; color: #fff; border: none; }

        @media print {
            @page { size: A5 portrait; margin: 0.4cm; }
            body { background: white; padding: 0; margin: 0; }
            .invoice-card { border: 1px solid #000; box-shadow: none; max-width: 100%; padding: 5px; }
            .invoice-actions { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="invoice-header">
        <div class="brand-info">
            <h1>HIKVISION</h1>
            <p>أنظمة أمنية ومراقبة ذكية</p>
        </div>
        <div class="invoice-title">
            <h2>فاتورة شراء</h2>
            <p>رقم: #<?php echo $order['order_id']; ?></p>
        </div>
    </div>

    <div class="info-section">
        <div>
            <p><strong>العميل:</strong> <?php echo $order['name']; ?></p>
            <p><strong>الهاتف:</strong> <?php echo $order['phone']; ?></p>
        </div>
        <div style="text-align: left;">
            <p><strong>التاريخ:</strong> <?php echo $order['order_date']; ?></p>
            <p><strong>الحالة:</strong> 
                <span style="font-weight:bold; color: <?php echo ($order_status == 'تم' ? '#28a745' : ($order_status == 'تم الإلغاء' ? '#dc3545' : '#ffc107')); ?>">
                    <?php echo $order_status; ?>
                </span>
            </p>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 45%;">المنتج</th>
                <th style="width: 15%;">السعر</th>
                <th style="width: 15%;">العدد</th>
                <th style="width: 25%;">الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $products_raw = $order['products'];
            $items = explode(',', $products_raw);
            $has_valid_items = false;

            foreach ($items as $item) {
                $item = trim($item);
                if (empty($item)) continue;

                $p_name = $item;
                $p_qty = 1;

                if (preg_match('/\(Qty:\s*(\d+)\)/i', $item, $matches)) {
                    $p_qty = intval($matches[1]);
                    $p_name = trim(preg_replace('/\(Qty:\s*\d+\)/i', '', $item));
                }

                $db_name = $conn->real_escape_string($p_name);
                $product_query = $conn->query("SELECT price FROM products WHERE product_name = '$db_name' LIMIT 1");
                
                $price_value = 0;
                if ($product_query && $product_query->num_rows > 0) {
                    $p_row = $product_query->fetch_assoc();
                    $price_value = floatval($p_row['price']);
                }

                $line_total = $price_value * $p_qty;

                echo "<tr>";
                echo "<td class='product-name'>" . $p_name . "</td>";
                echo "<td>" . ($price_value > 0 ? number_format($price_value, 2) . " EGP" : "0.00") . "</td>";
                echo "<td>" . $p_qty . "</td>";
                echo "<td>" . ($line_total > 0 ? number_format($line_total, 2) . " EGP" : "0.00") . "</td>";
                echo "</tr>";
                
                $has_valid_items = true;
            }
            ?>
        </tbody>
    </table>

    <div class="total-wrapper">
        <div class="total-box">
            إجمالي الحساب: <span><?php echo number_format($order['total'], 2); ?> EGP</span>
        </div>
    </div>
</div>

<div class="invoice-actions">
    <?php if ($order_status == 'قيد الانتظار'): ?>
        <a href="clear_cart.php?action=confirm&order_id=<?php echo $order['order_id']; ?>&phone=<?php echo urlencode($order['phone']); ?>" class="btn btn-confirm">تأكيد الطلب وطباعة الفاتورة 📄🛒</a>
        <a href="clear_cart.php?action=cancel&order_id=<?php echo $order['order_id']; ?>&phone=<?php echo urlencode($order['phone']); ?>" class="btn btn-cancel">إلغاء الطلب ❌</a>
    <?php else: ?>
        <button class="btn btn-print" onclick="window.print()">طباعة الفاتورة 📄</button>
        <a href="products.php" class="btn btn-home">العودة للمتجر 🏠</a>
    <?php endif; ?>
</div>

<script>
// حفظ بيانات العميل للكاش تلقائياً
localStorage.setItem("saved_customer_name", "<?php echo addslashes($order['name']); ?>");
localStorage.setItem("saved_customer_phone", "<?php echo addslashes($order['phone']); ?>");

// السحر هنا: لو راجع من زرار التأكيد، امسح السلة وافتح نافذة الطباعة فوراً
<?php if ($trigger_print): ?>
    localStorage.removeItem("cart"); // تفريغ السلة
    window.print();
<?php endif; ?>
</script>

</body>
</html>
<?php $conn->close(); ?>