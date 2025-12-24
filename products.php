<?php
include 'config.php';
include 'header.php';

// Lấy category_id hoặc từ khóa tìm kiếm
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($cat_id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE status='active' AND category_id=$cat_id");
    $category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM categories WHERE id=$cat_id"));
    $title = "Sản phẩm thuộc danh mục: " . htmlspecialchars($category['name']);
} elseif ($search !== '') {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE status='active' AND name LIKE '%$search_safe%'");
    $title = "Kết quả tìm kiếm cho: " . htmlspecialchars($search);
} else {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE status='active'");
    $title = "Tất cả sản phẩm";
}
?>

<style>
  .container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
  }
  .category-header {
    text-align: center;
    margin-bottom: 30px;
  }
  .category-header h2 {
    display: inline-block;
    font-size: 20px;
    font-weight: bold;
    color: #fff;
    background: #A7C7E7;
    padding: 10px 20px;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  .products {
    display: grid;
    grid-template-columns: repeat(4, 250px);
    justify-content: center;
    gap: 20px;
  }
  @media (max-width: 992px) {
    .products {
      grid-template-columns: repeat(2, 250px);
    }
  }
  @media (max-width: 576px) {
    .products {
      grid-template-columns: repeat(1, 250px);
    }
  }
  .product {
    display: flex;
    flex-direction: column;
    background: #fdfdfd;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 12px;
    text-align: center;
    transition: transform 0.2s ease;
    min-height: 320px;
  }
  .product:hover {
    transform: translateY(-3px);
  }
  .product img {
    aspect-ratio: 1 / 1;
    object-fit: cover;
    margin-bottom: 10px;
    border-radius: 6px;
    width: 100%;
  }
  .product-info strong {
    font-size: 15px;
    display: block;
    margin-bottom: 6px;
  }
  .product-info p {
    font-weight: bold;
    color: #A7C7E7;
    margin-bottom: 10px;
  }
  .btn-action {
    margin-top: auto;
    display: inline-block;
    padding: 10px 20px;
    background: #A7C7E7;
    border-radius: 6px;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.3s ease;
    color: #333;
  }
  .btn-action:hover {
    background: #8fb6e0;
    color: #fff;
  }
</style>

<div class="container">
  <div class="category-header">
    <h2><?php echo $title; ?></h2>
  </div>
  <div class="products">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="product">
        <img src="assets/images/products/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <div class="product-info">
          <strong><?php echo htmlspecialchars($row['name']); ?></strong>
          <p><?php echo number_format($row['price']); ?> VNĐ</p>
        </div>
        <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn-action">Xem chi tiết</a>
      </div>
    <?php } ?>
  </div>
</div>

<?php include 'footer.php'; ?>
