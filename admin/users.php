<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

function esc($val) {
    global $conn;
    return htmlspecialchars(trim($val));
}

if (isset($_POST['add'])) {
    $username = esc($_POST['username']);
    $email = esc($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $active = isset($_POST['active']) ? 1 : 0;

    mysqli_query($conn, "INSERT INTO users (username, email, password, role, active) 
                         VALUES ('$username', '$email', '$password', '$role', $active)");
}

if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $username = esc($_POST['username']);
    $email = esc($_POST['email']);
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $active = isset($_POST['active']) ? 1 : 0;

    mysqli_query($conn, "UPDATE users 
                         SET username='$username', email='$email', role='$role', active=$active 
                         WHERE id=$id");
}

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý người dùng</title>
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

form {
  background: var(--card-bg);
  padding: 20px;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
  justify-content: center;
}

input[type="text"],
input[type="email"],
input[type="password"],
select {
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 13px;
  width: 120px;
}

label {
  font-size: 13px;
}

button {
  background: var(--primary);
  color: var(--text-dark);
  border: none;
  padding: 8px 12px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s ease;
}

button:hover {
  background: var(--primary-hover);
  color: #fff;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 24px;
  background: var(--card-bg);
  box-shadow: var(--shadow);
  border-radius: var(--radius);
  overflow: hidden;
}

th {
  background: var(--primary);
  color: var(--text-dark);
  padding: 12px;
  font-weight: 600;
  text-align: center;
}

td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #eee;
}

tr:hover td {
  background: #f1f9ff;
}

.action-form {
  display: flex;
  gap: 6px;
  align-items: center;
  flex-wrap: nowrap;
  justify-content: center;
  overflow-x: auto;
}
</style>
</head>
<body>

<h2>Quản lý người dùng</h2>

<!-- Form thêm người dùng -->
<form method="POST">
  <input type="text" name="username" placeholder="Tên đăng nhập" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Mật khẩu" required>
  <select name="role">
    <option value="user">User</option>
    <option value="admin">Admin</option>
  </select>
  <label title="Hiển thị"><input type="checkbox" name="active" value="1" checked></label>
  <button type="submit" name="add">Thêm</button>
</form>

<!-- Danh sách người dùng -->
<table>
  <tr>
    <th>ID</th>
    <th>Tên đăng nhập</th>
    <th>Email</th>
    <th>Vai trò</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
  </tr>
  <?php while ($u = mysqli_fetch_assoc($users)) { ?>
  <tr>
    <td><?php echo $u['id']; ?></td>
    <td><?php echo esc($u['username']); ?></td>
    <td><?php echo esc($u['email']); ?></td>
    <td><?php echo $u['role'] === 'admin' ? 'Admin' : 'User'; ?></td>
    <td><?php echo ($u['active'] ?? 0) ? 'Hoạt động' : 'Bị ẩn'; ?></td>
    <td>
      <form method="POST" class="action-form">
        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
        <input type="text" name="username" value="<?php echo esc($u['username']); ?>">
        <input type="email" name="email" value="<?php echo esc($u['email']); ?>">
        <select name="role">
          <option value="user" <?php echo $u['role'] === 'user' ? 'selected' : ''; ?>>User</option>
          <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        <label title="Hiển thị"><input type="checkbox" name="active" value="1" <?php echo ($u['active'] ?? 0) ? 'checked' : ''; ?>></label>
        <button type="submit" name="edit">Sửa</button>
        <button type="submit" name="delete" onclick="return confirm('Xóa người dùng này?')">Xóa</button>
      </form>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
