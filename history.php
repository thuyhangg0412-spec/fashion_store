<?php
session_start();
include 'config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Lấy danh sách đơn hàng
$stmt = mysqli_prepare($conn, "SELECT id, total_price, address, payment_method, status, created_at 
                               FROM orders WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .history-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 30px;
        }
        .order-box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            background: #fcfcfc;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .order-header h3 {
            margin: 0;
            font-size: 20px;
        }
        .status {
            padding: 6px 12px;
            background: #A7C7E7;
            border-radius: 6px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        .order-box p {
            margin: 6px 0;
            font-size: 15px;
        }
        .order-box h4 {
            margin-top: 15px;
            font-size: 16px;
            color: #444;
        }
        .item-list {
            list-style: none;
            padding-left: 0;
            margin-top: 10px;
        }
        .item-list li {
            padding: 6px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .item-list li:last-child {
            border-bottom: none;
        }
        .empty-message {
            text-align: center;
            font-size: 16px;
            color: #999;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="history-container">
        <h2>Lịch sử đơn hàng</h2>

        <?php if (empty($orders)): ?>
            <div class="empty-message">Bạn chưa có đơn hàng nào.</div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-box">
                    <div class="order-header">
                        <h3>Đơn hàng #<?php echo $order['id']; ?></h3>
                        <span class="status"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <p><strong>Ngày đặt:</strong> <?php echo $order['created_at']; ?></p>
                    <p><strong>Địa chỉ giao hàng:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                    <p><strong>Phương thức thanh toán:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
                    <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_price'], 0, ',', '.'); ?> VNĐ</p>

                    <h4>Chi tiết sản phẩm:</h4>
                    <ul class="item-list">
                        <?php
                        $stmt = mysqli_prepare($conn, "SELECT oi.product_id, oi.quantity, oi.price, p.name 
                                                       FROM order_items oi 
                                                       JOIN products p ON oi.product_id = p.id 
                                                       WHERE oi.order_id = ?");
                        mysqli_stmt_bind_param($stmt, "i", $order['id']);
                        mysqli_stmt_execute($stmt);
                        $items_result = mysqli_stmt_get_result($stmt);
                        while ($item = mysqli_fetch_assoc($items_result)) {
                            echo "<li><strong>" . htmlspecialchars($item['name']) . "</strong> - SL: {$item['quantity']} - Giá: " . number_format($item['price'], 0, ',', '.') . " VNĐ</li>";
                        }
                        mysqli_stmt_close($stmt);
                        ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
