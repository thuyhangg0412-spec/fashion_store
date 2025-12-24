<?php
session_start();

// Xác định trang hiện tại
$currentPage = basename($_SERVER['PHP_SELF']);

// Các trang public: ai cũng xem được
$publicPages = ['index.php', 'login.php', 'register.php'];

// Nếu chưa đăng nhập và đang ở trang cần bảo vệ → chuyển về login
if (!isset($_SESSION['user_id']) && !in_array($currentPage, $publicPages)) {
    header("Location: login.php");
    exit;
}

// Nếu đã đăng nhập mà truy cập login/register → chuyển về index
if (isset($_SESSION['user_id']) && in_array($currentPage, ['login.php','register.php'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>VELVET PULSE Store</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      color: #333;
    }
    .banner-header {
      position: relative;
      width: 100%;
      height: 280px;
      overflow: hidden;
    }
    .banner-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .overlay-content {
      position: absolute;
      inset: 0;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: rgba(0,0,0,0.3);
    }
    .logo {
      font-size: 32px;
      font-weight: bold;
      color: #fff;
      margin-bottom: 15px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    .main-nav {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .main-nav a {
      font-weight: bold;
      color: #fff;
      padding: 8px 12px;
      border-radius: 6px;
      background: rgba(255,255,255,0.2);
      transition: background 0.3s ease;
      text-decoration: none;
    }
    .main-nav a:hover {
      background: rgba(255,255,255,0.5);
      color: #000;
    }
  </style>
</head>
<body>
<header class="banner-header">
  <div class="banner-image">
    <img src="assets/images/banner/banner.jpg" alt="Banner VELVET PULSE">
  </div>
  <div class="overlay-content">
    <h1 class="logo">VELVET PULSE</h1>
    <nav class="main-nav">
      <a href="index.php">Trang chủ</a>
      <a href="cart.php">Giỏ hàng</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="history.php">Lịch sử</a>
        <a href="profile.php">Hồ sơ</a>
        <a href="logout.php">Đăng xuất</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="admin/products.php">Quản lý</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="login.php">Đăng nhập</a>
        <a href="register.php">Đăng ký</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
