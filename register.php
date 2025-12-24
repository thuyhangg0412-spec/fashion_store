<?php
session_start();
include 'config.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); // lưu thẳng mật khẩu
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);

    if (empty($username) || empty($password) || empty($email) || empty($phone) || empty($address)) {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username=? OR email=?");
        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {
            $error = "Tên đăng nhập hoặc email đã tồn tại. Vui lòng chọn tên khác.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, email, phone, address, role) VALUES (?, ?, ?, ?, ?, 'customer')");
            mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $email, $phone, $address);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Đăng ký thành công. <a href='login.php'>Đăng nhập ngay</a>";
            } else {
                $error = "Lỗi: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .form-container {
            max-width: 500px;
            margin: 80px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 25px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            width: 100%;
        }
        .btn-register {
            padding: 10px;
            background: #A7C7E7;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-register:hover {
            background: #8fb6e0;
            color: #fff;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .message.error {
            color: red;
        }
        .message.success {
            color: green;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Đăng ký tài khoản</h2>

        <?php if (!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php elseif (!empty($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="password" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Số điện thoại:</label>
                <input type="text" name="phone" id="phone" required>
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ:</label>
                <input type="text" name="address" id="address" required>
            </div>

            <button type="submit" class="btn-register">Đăng ký</button>
        </form>
    </div>
</body>
</html>
