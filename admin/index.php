<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Fashion Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: #A7C7E7;
            color: #333;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        header h1 {
            font-size: 22px;
            margin: 0;
        }
        header a {
            font-weight: bold;
            color: #333;
            margin-left: 15px;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(255,255,255,0.6);
            transition: background 0.3s ease;
        }
        header a:hover {
            background: #fff;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu a {
            display: block;
            background: #A7C7E7;
            color: #333;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: background 0.3s ease;
        }

        .menu a:hover {
            background: #8fb6e0;
            color: #fff;
        }

        .section {
            background: #fff;
            border: 1px solid #ddd;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            text-align: center;
        }

        .section h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        footer {
            background: #eee;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

<header>
    <h1>TRANG CHỦ ADMIN - VELVET PULSE Store</h1>
    <div>
        <a href="../index.php">Trang chủ</a>
        <a href="../logout.php">Đăng xuất</a>
    </div>
</header>

<div class="container">
    <div class="menu">
        <a href="categories.php">Quản lý danh mục</a>
        <a href="products.php">Quản lý sản phẩm</a>
        <a href="orders.php">Quản lý đơn hàng</a>
        <a href="users.php">Quản lý người dùng</a>
    </div>

    <div class="section">
        <h2>Chào mừng Admin</h2>
        <p>Hãy chọn chức năng quản lý ở menu phía trên.</p>
    </div>
</div>

<footer>
    &copy; 2025 Fashion Store | VELVET PULSE
</footer>

</body>
</html>
