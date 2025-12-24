<?php
session_start();
include 'config.php';
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id");
while ($row = mysqli_fetch_assoc($result)) {
    echo "Đơn #".$row['id']." - ".$row['total_price']." VNĐ - Trạng thái: ".$row['status']."<br>";
}
?>
