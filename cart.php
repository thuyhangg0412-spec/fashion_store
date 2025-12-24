<?php
session_start();
include 'config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm sản phẩm vào giỏ hàng
if (isset($_POST['add'])) {
    $id = (int)$_POST['product_id'];
    $size = trim($_POST['size']);
    $color = trim($_POST['color']);
    $qty = max(1, (int)$_POST['quantity']);
    $key = $id . '_' . $size . '_' . $color;

    $_SESSION['cart'][$key] = [
        'id' => $id,
        'size' => $size,
        'color' => $color,
        'qty' => $qty
    ];

    header("Location: cart.php");
    exit;
}

// Xử lý cập nhật hoặc xóa sản phẩm
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    $key = $_POST['key'];

    if ($action === 'remove') {
        unset($_SESSION['cart'][$key]);
    } elseif ($action === 'update') {
        $id = (int)$_POST['id'];
        $size = trim($_POST['size']);
        $color = trim($_POST['color']);
        $qty = max(1, (int)$_POST['qty']);
        $newKey = $id . '_' . $size . '_' . $color;

        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'][$newKey] = ['id' => $id, 'size' => $size, 'color' => $color, 'qty' => $qty];
    }

    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - ONG CÓ BẦU Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .cart-container {
            max-width: 1100px;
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
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .cart-table th, .cart-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        .cart-table th {
            background: #A7C7E7;
            color: #fff;
        }
        .cart-table td select,
        .cart-table td input[type="number"] {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn-action {
            padding: 6px 12px;
            background: #A7C7E7;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin: 4px 0;
            transition: background 0.3s ease;
        }
        .btn-action:hover {
            background: #8fb6e0;
            color: #fff;
        }
        .checkout-button {
            display: inline-block;
            padding: 10px 20px;
            background: #A7C7E7;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            color: #333;
            transition: background 0.3s ease;
        }
        .checkout-button:hover {
            background: #8fb6e0;
            color: #fff;
        }
        .cart-actions {
            text-align: right;
            margin-top: 20px;
        }
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            background: #fdfdfd;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .empty-cart p {
            font-size: 18px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="cart-container">
    <h2>🛒 Giỏ hàng của bạn</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Size</th>
                    <th>Màu</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0;
                foreach ($_SESSION['cart'] as $key => $item):
                    $id = (int)$item['id'];
                    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
                    if (!$result || mysqli_num_rows($result) == 0) continue;
                    $row = mysqli_fetch_assoc($result);
                    $price = (int)$row['price'];
                    $qty = (int)$item['qty'];
                    $subtotal = $price * $qty;
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <select name="size" form="form-<?php echo $key; ?>">
                            <?php foreach (explode(",", $row['sizes'] ?? "") as $s): ?>
                                <option value="<?php echo trim($s); ?>" <?php if ($item['size'] == trim($s)) echo "selected"; ?>>
                                    <?php echo trim($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="color" form="form-<?php echo $key; ?>">
                            <?php foreach (explode(",", $row['color'] ?? "") as $c): ?>
                                <option value="<?php echo trim($c); ?>" <?php if ($item['color'] == trim($c)) echo "selected"; ?>>
                                    <?php echo trim($c); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><?php echo number_format($price); ?> VNĐ</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>" min="1" form="form-<?php echo $key; ?>">
                    </td>
                    <td><?php echo number_format($subtotal); ?> VNĐ</td>
                    <td>
                        <form method="POST" action="cart.php" id="form-<?php echo $key; ?>">
                            <input type="hidden" name="key" value="<?php echo htmlspecialchars($key); ?>">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="size" value="<?php echo htmlspecialchars($item['size']); ?>">
                            <input type="hidden" name="color" value="<?php echo htmlspecialchars($item['color']); ?>">
                            <input type="hidden" name="qty" value="<?php echo $qty; ?>">

                            <button type="submit" name="action" value="update" class="btn-action">Cập nhật</button><br>
                            <button type="submit" name="action" value="remove" class="btn-action" onclick="return confirm('Xóa sản phẩm này khỏi giỏ?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="5"><strong>Tổng cộng</strong></td>
                    <td colspan="2"><strong><?php echo number_format($total); ?> VNĐ</strong></td>
                </tr>
            </tbody>
        </table>
        <div class="cart-actions">
            <a href="checkout.php" class="checkout-button">Thanh toán</a>
        </div>
    <?php else: ?>
        <div class="empty-cart">
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="index.php" class="checkout-button">Quay lại mua sắm</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
