<?php
session_start();
include 'config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Lấy thông tin người dùng từ bảng users
$stmt = mysqli_prepare($conn, "SELECT username, email, phone, address FROM users WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
} else {
    die("Lỗi truy vấn dữ liệu người dùng.");
}

if (!$user) {
    die("Không tìm thấy thông tin người dùng.");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .profile-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 30px;
        }
        .profile-info {
            font-size: 16px;
            line-height: 1.6;
        }
        .profile-info p {
            margin: 10px 0;
        }
        .profile-info strong {
            display: inline-block;
            width: 150px;
            color: #555;
        }
        .form-group {
            text-align: center;
            margin-top: 30px;
        }
        .btn-logout {
            padding: 10px 20px;
            background: #A7C7E7;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-logout:hover {
            background: #8fb6e0;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Thông tin cá nhân</h2>
        <div class="profile-info">
            <p><strong>Tên đăng nhập:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Số điện thoại:</strong> <?php echo $user['phone'] ? htmlspecialchars($user['phone']) : "<em>Chưa cập nhật</em>"; ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo $user['address'] ? htmlspecialchars($user['address']) : "<em>Chưa cập nhật</em>"; ?></p>
        </div>

        <div class="form-group">
            <a href="logout.php"><button class="btn-logout">Đăng xuất</button></a>
        </div>
    </div>
</body>
</html>
