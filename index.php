<?php
include 'config.php';
include 'header.php';
?>

<style>
  body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    margin: 0;
    padding: 0;
    color: #333;
  }
  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .search-bar {
    max-width: 600px;
    margin: 30px auto;
    text-align: center;
  }
  .search-bar form {
    display: flex;
    gap: 10px;
    justify-content: center;
  }
  .search-bar input[type="text"],
  .search-bar button {
    padding: 10px;
    border-radius: 6px;
    font-size: 14px;
  }
  .search-bar input[type="text"] {
    flex: 1;
    border: 1px solid #ccc;
  }
  .search-bar button {
    background: #A7C7E7;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .search-bar button:hover {
    background: #8fb6e0;
    color: #fff;
  }
  .category-block {
    margin: 40px auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }
  .category-header {
    margin-bottom: 20px;
    text-align: center;
  }
  .category-header h2 {
    font-size: 28px;
    margin: 0;
  }
  .category-header a {
    font-weight: bold;
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
  }
  .category-header a:hover {
    color: #8fb6e0;
  }

  /* SẢN PHẨM NỔI BẬT: luôn 4 sản phẩm/hàng trên desktop */
  .products {
    display: grid;
    grid-template-columns: repeat(4, 250px); /* cố định 4 cột, mỗi card ~250px */
    gap: 20px;
    justify-content: center; /* canh giữa dãy sản phẩm */
  }
  @media (max-width: 992px) {
    .products {
      grid-template-columns: repeat(2, 250px); /* tablet: 2 cột */
    }
  }
  @media (max-width: 576px) {
    .products {
      grid-template-columns: repeat(1, 250px); /* mobile: 1 cột */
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
    width: 250px; /* khớp với kích thước cột để không giãn to bất thường */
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
    height: auto;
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
  .product a {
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
  .product a:hover {
    background: #8fb6e0;
    color: #fff;
  }
  .view-all {
    text-align: center;
    margin-top: 20px;
  }
  .view-all a {
    font-weight: bold;
    padding: 10px 20px;
    border-radius: 6px;
    background: #A7C7E7;
    text-decoration: none;
    transition: background 0.3s ease;
    color: #333;
    display: inline-block;
  }
  .view-all a:hover {
    background: #8fb6e0;
    color: #fff;
  }
  .no-products {
    text-align: center;
    color: #999;
    font-size: 14px;
    margin-top: 10px;
  }
</style>

<div class="container">
  <!-- Tìm kiếm sản phẩm -->
  <div class="search-bar">
    <form method="GET" action="products.php">
      <input type="text" name="search" placeholder="Tìm sản phẩm...">
      <button type="submit">Tìm kiếm</button>
    </form>
  </div>

  <?php
  $categories = mysqli_query($conn, "SELECT * FROM categories");
  if (!$categories) {
    echo "<p style='text-align:center; color:red;'>Không thể tải danh mục.</p>";
  } else {
    while ($cat = mysqli_fetch_assoc($categories)) {
      $cat_id = (int)$cat['id'];
      $cat_name = htmlspecialchars($cat['name']);

      $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id=$cat_id AND status='active' ORDER BY id DESC LIMIT 4");

      echo "<div class='category-block'>";
      echo "<div class='category-header'>";
      echo "<h2><a href='products.php?cat=$cat_id'>$cat_name</a></h2>";
      echo "</div>";

      if (!$products || mysqli_num_rows($products) == 0) {
        echo "<p class='no-products'>Chưa có sản phẩm nào trong danh mục này.</p>";
      } else {
        echo "<div class='products'>";
        while ($p = mysqli_fetch_assoc($products)) {
          echo "<div class='product'>";
          echo "<img src='assets/images/products/" . htmlspecialchars($p['image']) . "' alt='" . htmlspecialchars($p['name'] ?: "Sản phẩm") . "'>";
          echo "<div class='product-info'>";
          echo "<strong>" . htmlspecialchars($p['name']) . "</strong>";
          echo "<p>" . number_format($p['price']) . " VNĐ</p>";
          echo "</div>";
          echo "<a href='product_detail.php?id=" . $p['id'] . "'>Xem chi tiết</a>";
          echo "</div>";
        }
        echo "</div>";
      }

      echo "<div class='view-all'>";
      echo "<a href='products.php?cat=$cat_id'>Xem tất cả sản phẩm</a>";
      echo "</div>";

      echo "</div>";
    }
  }
  ?>
</div>

<?php include 'footer.php'; ?>
