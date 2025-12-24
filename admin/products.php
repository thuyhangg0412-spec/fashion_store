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

// Thêm sản phẩm
if (isset($_POST['add'])) {
    $name = esc($_POST['name']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $description = esc($_POST['description']);
    $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";
    $color = esc($_POST['color']);

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $targetDir = "../assets/images/products/";
    $targetFile = $targetDir . basename($imageName);

    if (!empty($imageName)) move_uploaded_file($tmpName, $targetFile);

    mysqli_query($conn, "INSERT INTO products (name, price, category_id, image, description, sizes, color) 
                         VALUES ('$name', $price, $category_id, '$imageName', '$description', '$sizes', '$color')");
    header("Location: products.php?cat=$category_id");
    exit;
}

// Sửa sản phẩm
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $name = esc($_POST['name']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $description = esc($_POST['description']);
    $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";
    $color = esc($_POST['color']);

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $targetDir = "../assets/images/products/";
    $targetFile = $targetDir . basename($imageName);

    $imageSql = "";
    if (!empty($imageName)) {
        move_uploaded_file($tmpName, $targetFile);
        $imageSql = ", image='$imageName'";
    }

    mysqli_query($conn, "UPDATE products 
                         SET name='$name', price=$price, category_id=$category_id, description='$description', sizes='$sizes', color='$color' $imageSql
                         WHERE id=$id");
    header("Location: products.php?cat=$category_id");
    exit;
}

// Xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: products.php?cat=" . (int)$_GET['cat']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý sản phẩm</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<style>
:root{
    --primary:#a7c7e7; /* xanh chính */
    --primary-600:#2b6fe3;
    --muted:#f1f5f9;
    --card-bg:#ffffff;
    --radius:10px;
    --gap:16px;
    --max-img-h:180px;
}

*{box-sizing:border-box}
body{
    margin:0;
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
    background: #eef3f7;
    color:#111827;
    padding:28px;
}

/* Header */
h2{
    text-align:center;
    margin:0 0 18px;
    font-size:22px;
    color:#0f172a;
}

/* Card wrapper */
.card{
    background:var(--card-bg);
    border-radius:var(--radius);
    padding:20px;
    box-shadow:0 6px 18px rgba(15,23,42,0.04);
    margin-bottom:18px;
}

/* danh mục links */
.category-list a{
    display:block;
    padding:10px 14px;
    background:#A7C7E7;
    color:#0b1220;
    border-radius:8px;
    text-decoration:none;
    margin:6px 8px 6px 0;
    font-weight:600;
    
}
.category-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 10px;
  margin-top: 12px;
}

.category-list a:hover{background:#8eb4de;color:#fff}

/* FORM chung */
.form-row{display:flex;gap:12px;align-items:flex-start;margin-top:12px}
.form-col{flex:1;min-width:0}
label{display:block;font-weight:600;margin-bottom:6px}
input[type="text"], input[type="number"], textarea, .file-input {
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #d1d5db;
    background:#fff;
    font-size:14px;
    outline:none;
}
textarea{min-height:80px;resize:vertical;font-family: "Segoe UI", Roboto, Arial, sans-serif;}
.file-input{padding:10px 6px}

/* sizes - hàng ngang */
.sizes-row{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:6px}
.sizes-row label{display:flex;align-items:center;gap:8px;font-weight:500}
.sizes-row input{width:18px;height:18px}

/* btn */
.btn{
    display:inline-block;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:700;
    cursor:pointer;
    border:none;
}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover{background:var(--primary-600)}
.btn-ghost{background:transparent;color:var(--primary);border:1px solid rgba(59,130,246,0.12)}
.btn-danger{background:#ef4444;color:#fff}

/* product list */
.products-list{display:flex;flex-direction:column;gap:18px;margin-top:6px}
.product{
    display:flex;
    gap:18px;
    padding:18px;
    border-radius:12px;
    background:var(--card-bg);
    align-items:flex-start;
    box-shadow:0 2px 10px rgba(2,6,23,0.03);
}
.product-left{flex:0 0 160px}
.product-left img{
    width:160px;
    height:var(--max-img-h);
    object-fit:cover;
    border-radius:8px;
    display:block;
    border:1px solid #e6eef8;
}
.product-right{flex:1}

/* product info */
.product-right h3{margin:0 0 8px;font-size:20px}
.product-meta p{margin:6px 0;color:#111827}
.product-actions{margin-top:10px;display:flex;gap:10px;align-items:center}

/* edit form (hidden by default) */
.edit-form{
    margin-top:14px;
    padding:14px;
    border-left:4px solid var(--primary);
    border-radius:8px;
    background:#fbfdff;
}

/* responsive: small screens */
@media (max-width:900px){
    .form-row{flex-direction:column}
    .product{flex-direction:column}
    .product-left{flex:0 0 auto;text-align:center}
    .product-left img{margin:0 auto}
}
</style>

<script>
function toggleEdit(id){
    var el = document.getElementById('editForm'+id);
    if(!el) return;
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
    // smooth scroll to the form when opening (desktop)
    if(el.style.display === 'block'){
        setTimeout(function(){
            el.scrollIntoView({behavior:'smooth', block:'center'});
        },100);
    }
}
</script>
</head>
<body>

<h2>Quản lý sản phẩm</h2>

<?php
if (!isset($_GET['cat'])) {
    echo "<div class='card'><h3>Chọn danh mục</h3><div class='category-list'>";
    $cats = mysqli_query($conn, "SELECT * FROM categories");
    while ($c = mysqli_fetch_assoc($cats)) {
        echo "<a href='products.php?cat=".$c['id']."'>".esc($c['name'])."</a>";
    }
    echo "</div></div>";
    exit;
}

$cat_id = (int)$_GET['cat'];
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM categories WHERE id=$cat_id"));
if (!$category) {
    echo "<div class='card'>Danh mục không tồn tại.</div>";
    exit;
}
?>

<div class="card">
    <h3>Danh mục: <?php echo esc($category['name']); ?></h3>
</div>

<!-- FORM ADD -->
<div class="card">
    <h3>Thêm sản phẩm</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="add" value="1">
        <input type="hidden" name="category_id" value="<?php echo $cat_id; ?>">

        <div class="form-row">
            <div class="form-col">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" required>
            </div>
            <div style="width:170px">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" required>
            </div>
        </div>

        <div class="form-row" style="margin-top:12px">
            <div class="form-col">
                <label>Ảnh</label>
                <input type="file" name="image" class="file-input" accept="image/*">
            </div>
            <div class="form-col">
                <label>Màu sắc (phân cách bằng dấu phẩy)</label>
                <input type="text" name="color" placeholder="Ví dụ: Đen, Trắng">
            </div>
        </div>

        <div style="margin-top:12px">
            <label>Mô tả</label>
            <textarea name="description" placeholder="Mô tả ngắn..."></textarea>
        </div>

        <div style="margin-top:12px">
            <label>Size có sẵn</label>
            <div class="sizes-row">
                <?php foreach (['S','M','L','XL'] as $s): ?>
                    <label><input type="checkbox" name="sizes[]" value="<?php echo $s; ?>"> <?php echo $s; ?></label>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="margin-top:16px">
            <button class="btn btn-primary" type="submit">Thêm sản phẩm</button>
        </div>
    </form>
</div>

<!-- DANH SÁCH SẢN PHẨM -->
<div class="products-list">
<?php
$products = mysqli_query($conn, "SELECT * FROM products WHERE category_id=$cat_id ORDER BY id DESC");
while ($p = mysqli_fetch_assoc($products)):
    $imgUrl = !empty($p['image']) ? "../assets/images/products/".esc($p['image']) : "https://via.placeholder.com/160x160?text=No+Image";
?>
    <div class="product card">
        <div class="product-left">
            <img src="<?php echo esc($imgUrl); ?>" alt="<?php echo esc($p['name']); ?>">
        </div>
        <div class="product-right">
            <h3><?php echo esc($p['name']); ?></h3>
            <div class="product-meta">
                <p><strong>Giá:</strong> <?php echo number_format($p['price']); ?> VNĐ</p>
                <p><strong>Mô tả:</strong> <?php echo esc($p['description']); ?></p>
                <p><strong>Size:</strong> <?php echo esc($p['sizes']); ?></p>
                <p><strong>Màu sắc:</strong> <?php echo esc($p['color']); ?></p>
            </div>

            <div class="product-actions">
                <!-- Nút Sửa (xanh) -->
                <button class="btn btn-primary" onclick="toggleEdit(<?php echo $p['id']; ?>)">Sửa</button>

                <!-- Nút Xóa (chuyển sang xanh để đồng bộ) -->
                <a class="btn btn-ghost" href="products.php?cat=<?php echo $cat_id; ?>&delete=<?php echo $p['id']; ?>" onclick="return confirm('Xóa sản phẩm này?');">Xóa</a>
            </div>

            <!-- FORM EDIT (ẩn/hiện giống form add) -->
            <div id="editForm<?php echo $p['id']; ?>" class="edit-form" style="display:none">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="edit" value="1">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="category_id" value="<?php echo $cat_id; ?>">

                    <div class="form-row">
                        <div class="form-col">
                            <label>Tên</label>
                            <input type="text" name="name" value="<?php echo esc($p['name']); ?>">
                        </div>
                        <div style="width:170px">
                            <label>Giá</label>
                            <input type="number" name="price" value="<?php echo esc($p['price']); ?>">
                        </div>
                    </div>

                    <div class="form-row" style="margin-top:12px">
                        <div class="form-col">
                            <label>Ảnh mới (nếu muốn thay)</label>
                            <input type="file" name="image" class="file-input" accept="image/*">
                        </div>
                        <div class="form-col">
                            <label>Màu sắc</label>
                            <input type="text" name="color" value="<?php echo esc($p['color']); ?>">
                        </div>
                    </div>

                    <div style="margin-top:12px">
                        <label>Mô tả</label>
                        <textarea name="description"><?php echo esc($p['description']); ?></textarea>
                    </div>

                    <div style="margin-top:12px">
                        <label>Size có sẵn</label>
                        <div class="sizes-row">
                            <?php $sizesArr = array_filter(array_map('trim', explode(",", $p['sizes']))); ?>
                            <?php foreach (['S','M','L','XL'] as $s): 
                                $checked = in_array($s, $sizesArr) ? 'checked' : '';
                            ?>
                                <label><input type="checkbox" name="sizes[]" value="<?php echo $s; ?>" <?php echo $checked; ?>> <?php echo $s; ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div style="margin-top:14px">
                        <button class="btn btn-primary" type="submit">Cập nhật</button>
                        <button type="button" class="btn" onclick="toggleEdit(<?php echo $p['id']; ?>)">Hủy</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
