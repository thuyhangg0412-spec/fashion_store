<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

function esc($val) {
    global $conn;
    return htmlspecialchars(mysqli_real_escape_string($conn, trim($val)));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $status = esc($_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
}

$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý đơn hàng</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
:root {
  --primary: #A7C7E7;
  --primary-hover: #8fb6e0;
  --text-dark: #0b1220;
  --bg-light: #eef3f7;
  --card-bg: #ffffff;
  --radius: 10px;
  --shadow: 0 4px 12px rgba(0,0,0,0.05);
}

body {
  margin: 0;
  font-family: "Segoe UI", Roboto, Arial, sans-serif;
  background: var(--bg-light);
  padding: 28px;
  color: var(--text-dark);
}

h2 {
  text-align: center;
  font-size: 24px;
  margin-bottom: 24px;
}

.order-card {
  background: var(--card-bg);
  border-radius: var(--radius);
  padding: 20px;
  box-shadow: var(--shadow);
  margin-bottom: 20px;
  display: flex;
  gap: 20px;
  align-items: flex-start;
}

.order-image {
  flex: 0 0 120px;
}
.order-image img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.order-content {
  flex: 1;
}

.order-content strong {
  font-size: 18px;
  display: block;
  margin-bottom: 8px;
}

.order-info p {
  margin: 6px 0;
  font-size: 14px;
}

.order-actions {
  margin-top: 12px;
  display: flex;
  gap: 10px;
  align-items: center;
  flex-wrap: wrap;
}

select {
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
}

button {
  background: var(--primary);
  color: var(--text-dark);
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s ease;
}

button:hover {
  background: var(--primary-hover);
  color: #fff;
}

a {
  text-decoration: none;
  color: var(--primary);
  font-weight: 500;
}
a:hover {
  text-decoration: underline;
}

@media (max-width: 768px) {
  .order-card {
    flex-direction: column;
    align-items: center;
  }
  .order-image img {
    margin-bottom: 12px;
  }
}
</style>
</head>
<body>

<h2>Quản lý đơn hàng</h2>

<?php while ($row = mysqli_fetch_assoc($orders)) {
    // Lấy sản phẩm đầu tiên trong đơn hàng
    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$row['id']} LIMIT 1"));
    $product = $item ? mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id={$item['product_id']}")) : null;
    $img = ($product && !empty($product['image'])) ? "../assets/images/products/" . esc($product['image']) : "https://via.placeholder.com/120x120?text=No+Image";
?>

<div class="order-card">
  <div class="order-image">
    <img src="<?php echo $img; ?>" alt="Ảnh sản phẩm">
  </div>
  <div class="order-content">
    <strong>Đơn #<?php echo $row['id']; ?></strong>
    <div class="order-info">
      <p>Khách hàng ID: <?php echo $row['user_id']; ?></p>
      <p>Tổng tiền: <?php echo number_format($row['total_price']); ?> VNĐ</p>
      <p>Địa chỉ: <?php echo esc($row['address']); ?></p>
      <p>Thanh toán: <?php echo esc($row['payment_method']); ?></p>
      <p>Trạng thái hiện tại: <strong><?php echo esc($row['status']); ?></strong></p>
      <p><a href="order_detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a></p>
    </div>

    <form method="POST" class="order-actions">
      <input type="hidden" name="update" value="1">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <select name="status">
        <option value="pending" <?php if($row['status']=='pending') echo 'selected'; ?>>Chờ xử lý</option>
        <option value="confirmed" <?php if($row['status']=='confirmed') echo 'selected'; ?>>Đã xác nhận</option>
        <option value="shipped" <?php if($row['status']=='shipped') echo 'selected'; ?>>Đã giao hàng</option>
        <option value="cancelled" <?php if($row['status']=='cancelled') echo 'selected'; ?>>Đã hủy</option>
      </select>
      <button type="submit">Cập nhật</button>
    </form>
  </div>
</div>
<?php } ?>

</body>
</html>
