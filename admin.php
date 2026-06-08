<?php
// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("sql206.infinityfree.com", "if0_41983736", "Abosefyn", "if0_41983736_my_shop");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. حذف الطلب
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM orders WHERE order_id = $id");
    header("Location: admin.php"); 
    exit();
}

// 3. 🔍 استقبال كلمة البحث وتأمينها وتنظيفها من علامة (#) تلقائياً
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_clean = str_replace('#', '', $search); // 👈 حركة صايعة تشيل الشباك لو العميل نسخه بالغلط
$search_db = $conn->real_escape_string($search_clean);

// 4. بناء الاستعلام بشكل ديناميكي بناءً على البحث
$query = "SELECT o.order_id, c.name, c.phone, o.products, o.total, o.order_date, o.status 
          FROM orders o 
          JOIN customers c ON o.customer_id = c.id";

// لو الأدمن كتب حاجة في خانة البحث، بنفعل شرط الـ WHERE
if (!empty($search_db)) {
    $query .= " WHERE o.order_id LIKE '%$search_db%' 
                OR c.name LIKE '%$search_db%' 
                OR c.phone LIKE '%$search_db%'";
}

// ترتيب من الأحدث للأقدم دايماً
$query .= " ORDER BY o.order_id DESC";
$all_orders = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - إدارة الطلبات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f6f9; padding: 15px; margin: 0; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 12px 18px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .btn-home { display: inline-block; padding: 5px 15px; background: #333; color: #fff; text-decoration: none; border-radius: 4px; font-size: 0.8rem; }
        h2 { color: #e50914; border-bottom: 2px solid #222; padding-bottom: 5px; font-size: 1.2rem; margin-top: 10px; margin-bottom: 15px; }
        
        .search-container {
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #e3e6f0;
        }
        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .search-input {
            font-family: 'Cairo', sans-serif;
            flex: 1;
            padding: 8px 12px;
            font-size: 0.9rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
        }
        .search-input:focus {
            border-color: #e50914;
        }
        .btn-search {
            font-family: 'Cairo', sans-serif;
            padding: 8px 20px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 0.85rem;
        }
        .btn-search:hover { background: #b20710; }
        .btn-reset {
            font-family: 'Cairo', sans-serif;
            padding: 8px 15px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
            display: inline-block;
        }
        .btn-reset:hover { background: #5a6268; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #dee2e6; padding: 10px 8px; text-align: center; vertical-align: middle; font-size: 0.85rem; }
        th { background-color: #222; color: white; }
        
        .badge { padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; display: inline-block; }
        .badge-pending { color: #856404; background-color: #fff3cd; border: 1px solid #ffeeba; }
        .badge-confirmed { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; }
        .badge-canceled { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; }
        
        .btn-delete { color: white; background: #e50914; padding: 4px 10px; text-decoration: none; border-radius: 3px; font-size: 0.75rem; }
        .btn-delete:hover { background: #b20710; }
    </style>
</head>
<body>

<div class="container">
    <div style="text-align: left; margin-bottom: 10px;">
        <a href="products.php" class="btn-home">العودة للمتجر 🏠</a>
    </div>
    
    <h2>لوحة إدارة طلبات Hikvision 🛠️</h2>
    
    <div class="search-container">
        <form method="GET" action="admin.php" class="search-form">
            <input type="text" name="search" class="search-input" 
                   value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="ابحث برقم الفاتورة (مثال: 17797...)، اسم العميل، أو رقم الهاتف...">
            
            <button type="submit" class="btn-search">بحث 🔍</button>
            
            <?php if (!empty($search)): ?>
                <a href="admin.php" class="btn-reset">عرض الكل ↩️</a>
            <?php endif; ?>
        </form>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>رقم الفاتورة</th>
                <th>التاريخ والوقت</th>
                <th>اسم العميل</th>
                <th>رقم التليفون</th>
                <th>المنتجات المطلوبة</th>
                <th>إجمالي الحساب</th>
                <th>الحالة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($all_orders && $all_orders->num_rows > 0): ?>
                <?php while($row = $all_orders->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?php echo $row['order_id']; ?></strong></td>
                    <td style="color: #666; font-size: 0.8rem;"><?php echo $row['order_date']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td style="text-align: right; max-width: 250px;"><?php echo $row['products']; ?></td>
                    <td style="color: #e50914; font-weight: bold;"><?php echo number_format($row['total'], 2); ?> EGP</td>
                    
                    <td>
                        <?php 
                        $status = trim($row['status'] ?? '');
                        if (empty($status) || $status == 'قيد الانتظار') {
                            echo '<span class="badge badge-pending">⏳ قيد الانتظار</span>';
                        } elseif ($status == 'مؤكد') {
                            echo '<span class="badge badge-confirmed">✅ مؤكد (تم)</span>';
                        } elseif ($status == 'ملغي') {
                            echo '<span class="badge badge-canceled">❌ ملغي</span>';
                        } else {
                            echo '<span class="badge" style="background:#eee;">' . $status . '</span>';
                        }
                        ?>
                    </td>
                    
                    <td>
                        <a href="?delete_id=<?php echo $row['order_id']; ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذا الطلب نهائياً؟')">حذف ❌</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="padding: 30px; color: #777;">
                        <?php if(!empty($search)): ?>
                            لا توجد نتائج تطابق بحثك عن: "<strong><?php echo htmlspecialchars($search); ?></strong>"
                        <?php else: ?>
                            لا يوجد أي طلبات مسجلة حتى الآن.
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php $conn->close(); ?>