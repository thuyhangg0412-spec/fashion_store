<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$order_id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$order_id");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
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
  color: var(--text-dark);
}

.table-wrapper {
  background: var(--card-bg);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  font-size: 15px;
}

th {
  background: var(--primary);
  color: var(--text-dark);
  padding: 12px;
  text-align: center;
  font-weight: 600;
}

td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #eee;
}

tr:hover td {
  background: #f1f9ff;
}

.total-row td {
  font-weight: bold;
  background: #f9f9f9;
}
</style>
</head>
<body>

<h2>Chi tiết đơn hàng #<?php echo $order_id; ?></h2>

<div class="table-wrapper">
<table>
  <tr>
    <th>Sản phẩm ID</th>
    <th>Số lượng</th>
    <th>Giá (VNĐ)</th>
    <th>Thành tiền</th>
  </tr>
  <?php
  $total = 0;
  while ($row = mysqli_fetch_assoc($result)) {
      $subtotal = $row['quantity'] * $row['price'];
      $total += $subtotal;
      echo "<tr>
              <td>{$row['product_id']}</td>
              <td>{$row['quantity']}</td>
              <td>".number_format($row['price'], 0, ',', '.')."</td>
              <td>".number_format($subtotal, 0, ',', '.')."</td>
            </tr>";
  }
  ?>
  <tr class="total-row">
    <td colspan="3">Tổng cộng</td>
    <td><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</td>
  </tr>
</table>
</div>

</body>
</html>
