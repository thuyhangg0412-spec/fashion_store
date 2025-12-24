<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

function esc($val) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($val));
}

// Thêm danh mục
if (isset($_POST['add'])) {
    $name = esc($_POST['name']);
    $visible = isset($_POST['visible']) ? 1 : 0;
    mysqli_query($conn, "INSERT INTO categories (name, visible) VALUES ('$name', $visible)");
}

// Sửa danh mục
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $name = esc($_POST['name']);
    $visible = isset($_POST['visible']) ? 1 : 0;
    mysqli_query($conn, "UPDATE categories SET name='$name', visible=$visible WHERE id=$id");
}

// Xóa danh mục
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
}

// Lấy danh sách danh mục
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY sort_order ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý danh mục</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 40px;
            color: #333;
        }
        h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 30px;
        }
        .form-add {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .form-add input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            width: 220px;
        }
        .form-add label {
            font-size: 14px;
        }
        .form-add button {
            padding: 10px 16px;
            background: #A7C7E7;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            color: #333;
        }
        .form-add button:hover {
            background: #8fb6e0;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
        }
        th {
            background: #A7C7E7;
            color: #333;
        }
        .form-edit {
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }
        .form-edit input[type="text"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 13px;
            width: 180px;
        }
        .form-edit label {
            font-size: 13px;
        }
        .form-edit button {
            padding: 8px 12px;
            background: #A7C7E7;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            color: #333;
        }
        .form-edit button:hover {
            background: #8fb6e0;
            color: #fff;
        }
        .delete-link {
            color: red;
            font-weight: bold;
            margin-left: 10px;
            text-decoration: none;
        }
        .delete-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Quản lý danh mục sản phẩm</h2>

<!-- Form thêm danh mục -->
<form method="POST" class="form-add">
    <input type="text" name="name" placeholder="Tên danh mục" required>
    <label><input type="checkbox" name="visible" value="1" checked> Hiển thị</label>
    <button type="submit" name="add">Thêm</button>
</form>

<!-- Danh sách danh mục -->
<table>
    <tr>
        <th>ID</th>
        <th>Tên danh mục</th>
        <th>Hiển thị</th>
        <th>Hành động</th>
    </tr>
    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
    <tr>
        <td><?php echo $c['id']; ?></td>
        <td><?php echo esc($c['name']); ?></td>
        <td><?php echo $c['visible'] ? 'Có' : 'Không'; ?></td>
        <td>
            <form method="POST" class="form-edit">
                <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                <input type="text" name="name" value="<?php echo esc($c['name']); ?>">
                <label><input type="checkbox" name="visible" value="1" <?php echo $c['visible'] ? 'checked' : ''; ?>> Hiển thị</label>
                <button type="submit" name="edit">Cập nhật</button>
                <a href="categories.php?delete=<?php echo $c['id']; ?>" class="delete-link" onclick="return confirm('Xóa danh mục này?')">Xóa</a>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
