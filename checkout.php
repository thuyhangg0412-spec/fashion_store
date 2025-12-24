<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    echo "<!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <title>Thanh toán</title>
        <style>
            body { font-family: Arial; background: #f9f9f9; margin:0; padding:0; }
            .checkout-container {
                max-width: 800px; margin:60px auto; padding:30px;
                background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);
                text-align:center;
            }
            .btn-action {
                display:inline-block; margin-top:20px; padding:10px 20px;
                background:#A7C7E7; border:none; border-radius:6px;
                font-weight:bold; text-decoration:none; color:#333;
                transition:background 0.3s ease; cursor:pointer;
            }
            .btn-action:hover { background:#8fb6e0; color:#fff; }
        </style>
    </head>
    <body>
        <div class='checkout-container'>
            <h3 style='color:red;'>Không thể đặt hàng: chưa đăng nhập hoặc giỏ hàng trống.</h3>
            <a href='login.php' class='btn-action'>Đăng nhập ngay</a>
        </div>
    </body>
    </html>";
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Lấy địa chỉ mặc định
$stmt = mysqli_prepare($conn, "SELECT address FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
$default_address = $user['address'] ?? "Chưa có địa chỉ";

// Lấy thông tin sản phẩm
$items = [];
$total = 0;
foreach ($_SESSION['cart'] as $key => $item) {
    $id = (int)$item['id'];
    $qty = (int)$item['qty'];
    $size = $item['size'];
    $color = $item['color'];
    $result = mysqli_query($conn, "SELECT name, price FROM products WHERE id=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        $price = (int)$row['price'];
        $subtotal = $price * $qty;
        $total += $subtotal;
        $items[] = [
            'id' => $id,
            'name' => $row['name'],
            'size' => $size,
            'color' => $color,
            'qty' => $qty,
            'price' => $price,
            'subtotal' => $subtotal
        ];
    }
}

// Xử lý đặt hàng
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temp_address = trim($_POST['temp_address']);
    $delivery_address = $temp_address ?: $default_address;

    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, total_price, address, payment_method, status) VALUES (?, ?, ?, 'COD', 'pending')");
    mysqli_stmt_bind_param($stmt, "ids", $user_id, $total, $delivery_address);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    foreach ($items as $product) {
        $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiii", $order_id, $product['id'], $product['qty'], $product['price']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    unset($_SESSION['cart']);
    echo "<!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <title>Đặt hàng thành công</title>
        <style>
            body { font-family: Arial; background:#f9f9f9; margin:0; padding:0; }
            .order-success {
                max-width:800px; margin:60px auto; padding:30px;
                background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);
                text-align:center;
            }
            .delivery-address { margin:10px 0; font-size:16px; color:#444; }
            .checkout-actions { margin-top:20px; }
            .btn-action {
                display:inline-block; margin:10px; padding:10px 20px;
                background:#A7C7E7; border:none; border-radius:6px;
                font-weight:bold; text-decoration:none; color:#333;
                transition:background 0.3s ease; cursor:pointer;
            }
            .btn-action:hover { background:#8fb6e0; color:#fff; }
        </style>
    </head>
    <body>
        <div class='order-success'>
            <h3>Đặt hàng thành công!</h3>
            <p>Mã đơn hàng: <strong>#$order_id</strong></p>
            <p>Đơn hàng sẽ được giao tới:</p>
            <div class='delivery-address'>" . htmlspecialchars($delivery_address) . "</div>
            <div class='checkout-actions'>
                <a href='index.php' class='btn-action'>Tiếp tục mua sắm</a>
                <a href='history.php' class='btn-action'>Xem lịch sử đơn hàng</a>
            </div>
        </div>
    </body>
    </html>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <style>
        body { font-family: Arial; background:#f9f9f9; margin:0; padding:0; color:#333; }
        .checkout-container {
            max-width:1000px; margin:40px auto; padding:30px;
            background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);
        }
        h2 { text-align:center; font-size:26px; margin-bottom:30px; }
        .checkout-info { margin-bottom:20px; font-size:15px; }
        .info-row { margin-bottom:8px; }
        .checkout-section { margin-bottom:20px; }
        .checkout-section input[type="text"] {
            width:100%; padding:10px; border:1px solid #ccc;
            border-radius:6px; font-size:14px;
        }
        .cart-table {
            width:100%; border-collapse:collapse; margin-top:20px;
        }
        .cart-table th, .cart-table td {
            padding:12px; border-bottom:1px solid #ddd; text-align:center;
        }
        .cart-table th { background:#A7C7E7; color:#fff; }
        .checkout-actions { text-align:center; margin-top:30px; }
        .btn-action {
            display:inline-block; padding:10px 20px; background:#A7C7E7;
            border:none; border-radius:6px; font-weight:bold;
            text-decoration:none; color:#333; transition:background 0.3s ease;
            cursor:pointer;
        }
        .btn-action:hover { background:#8fb6e0; color:#fff; }
    </style>
</head>
<body>
<div class="checkout-container">
    <h2>Thanh toán đơn hàng</h2>

    <div class="checkout-info">
        <div class="info-row"><strong>Địa chỉ mặc định:</strong> <?php echo htmlspecialchars($default_address); ?></div>
        <div class="info-row"><strong>Phương thức thanh toán:</strong> Thanh toán khi nhận hàng (COD)</div>
    </div>

    <form method="POST">
        <div class="checkout-section">
            <label for="temp_address">Địa chỉ giao hàng tạm thời (nếu muốn thay đổi):</label>
            <input type="text" name="temp_address" id="temp_address" placeholder="Nhập địa chỉ khác nếu cần">
        </div>

        <h3>Sản phẩm trong đơn hàng</h3>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Size</th>
                    <th>Màu</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['size']); ?></td>
                    <td><?php echo htmlspecialchars($product['color']); ?></td>
                    <td><?php echo number_format($product['price']); ?> VNĐ</td>
                    <td><?php echo $product['qty']; ?></td>
                    <td><?php echo number_format($product['subtotal']); ?> VNĐ</td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="5"><strong>Tổng cộng</strong></td>
                    <td><strong><?php echo number_format($total); ?> VNĐ</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="checkout-actions">
            <button type="submit" class="btn-action">Xác nhận đặt hàng</button>
        </div>
    </form>
</div>
</body>
</html>
