<?php
session_start();
include 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Sản phẩm không hợp lệ.");

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id AND status='active'");
if (!$result || mysqli_num_rows($result) == 0) die("Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.");
$product = mysqli_fetch_assoc($result);

$reviews = mysqli_query($conn, "SELECT r.*, u.username 
                                FROM reviews r 
                                JOIN users u ON r.user_id=u.id 
                                WHERE product_id=$id");

$avg_result = mysqli_query($conn, "SELECT AVG(rating) AS avg_rating FROM reviews WHERE product_id=$id");
$avg_row = mysqli_fetch_assoc($avg_result);
$avg_rating = $avg_row && $avg_row['avg_rating'] !== null ? round($avg_row['avg_rating'], 1) : 0;

$review_count = mysqli_num_rows($reviews);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['name']) ?> - ONG CÓ BẦU Store</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .product-layout {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      align-items: flex-start;
    }
    .product-image {
      flex: 1;
      min-width: 300px;
    }
    .product-image img {
      width: 80%;
      aspect-ratio: 1 / 1;
      object-fit: cover;
      border-radius: 8px;
    }
    .product-info {
      flex: 1;
      min-width: 300px;
    }
    .product-info h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }
    .rating {
      margin-bottom: 10px;
    }
    .stars {
      display: inline-block;
    }
    .star {
      color: gold;
      font-size: 20px;
      margin-right: 2px;
    }
    .star.empty {
      color: #ccc;
    }
    .price {
      font-size: 18px;
      font-weight: bold;
      color: #A7C7E7;
      margin-bottom: 15px;
    }
    .desc {
      font-size: 15px;
      margin-bottom: 20px;
      line-height: 1.5;
    }
    .form-group {
      margin-bottom: 15px;
    }
    select, input[type="number"], textarea {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      width: 100%;
      max-width: 300px;
    }
    textarea {
      width: 100%;
      max-width: 100%;
      min-height: 100px;
      resize: vertical;
      background: #fcfcfc;
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 12px;
      font-size: 14px;
      line-height: 1.5;
      box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    }
    button {
      padding: 10px 20px;
      background: #A7C7E7;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #8fb6e0;
      color: #fff;
    }

    .product-review {
      margin-top: 50px;
    }
    .product-review h3 {
      font-size: 22px;
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }
    .review-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .review-item {
      background: #fdfdfd;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
    }
    .review-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }
    .review-user {
      font-weight: bold;
      color: #333;
    }
    .review-stars {
      font-size: 18px;
    }
    .review-stars .star {
      color: gold;
      margin-right: 2px;
    }
    .review-stars .star.empty {
      color: #ccc;
    }
    .review-comment {
      font-size: 14px;
      line-height: 1.5;
      color: #444;
    }

    .review-form {
      margin-top: 40px;
      padding: 20px;
      background: #fdfdfd;
      border: 1px solid #ddd;
      border-radius: 8px;
    }
    .review-form h3 {
      font-size: 20px;
      margin-bottom: 15px;
      text-align: center;
    }
    .review-form .form-group {
      margin-bottom: 15px;
    }
    .review-form .star-rating .star {
      font-size: 24px;
      color: #ccc;
      cursor: pointer;
      margin-right: 5px;
      transition: color 0.2s ease;
      user-select: none;
    }
    .review-form .star-rating .star.selected {
      color: gold;
    }
    a {
      color: #A7C7E7;
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      color: #8fb6e0;
    }
  </style>
</head>
<body>

<div class="product-detail container">
  <div class="product-layout">
    <div class="product-image">
      <img src="assets/images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="product-info">
      <h2><?= htmlspecialchars($product['name']) ?></h2>

      <?php if ($avg_rating > 0): ?>
        <p class="rating">
          Đánh giá trung bình:
          <span class="stars">
            <?php
              $fullStars = floor($avg_rating);
              $halfStar = ($avg_rating - $fullStars) >= 0.5;
              for ($i = 0; $i < $fullStars; $i++) echo "<span class='star'>★</span>";
              if ($halfStar) echo "<span class='star'>★</span>";
              for ($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++) echo "<span class='star empty'>★</span>";
            ?>
          </span>
          (<?= $avg_rating ?>/5 từ <?= $review_count ?> đánh giá)
        </p>
      <?php else: ?>
        <p class="rating">Chưa có đánh giá nào.</p>
      <?php endif; ?>

      <p class="price">Giá: <?= number_format((float)$product['price']) ?> VNĐ</p>
      <p class="desc"><?= nl2br(htmlspecialchars($product['description'] ?? "")) ?></p>

      <form method="POST" action="cart.php">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

        <div class="form-group">
          <label>Chọn size:</label>
          <select name="size" required>
            <?php 
              $sizes = array_filter(array_map('trim', explode(",", $product['sizes'] ?? "")));
              foreach ($sizes as $s) {
                echo "<option value='".htmlspecialchars($s)."'>".htmlspecialchars($s)."</option>";
              }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Chọn màu:</label>
          <select name="color" required>
            <?php 
              $colors = array_filter(array_map('trim', explode(",", $product['color'] ?? "")));
              foreach ($colors as $c) {
                echo "<option value='".htmlspecialchars($c)."'>".htmlspecialchars($c)."</option>";
              }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Số lượng:</label>
          <input type="number" name="quantity" value="1" min="1">
        </div>

        <button type="submit" name="add">Thêm vào giỏ hàng</button>
      </form>
    </div>
  </div>

  <div class="product-review">
    <h3>Đánh giá sản phẩm (<?= $review_count ?>)</h3>
    <div class="review-list">
      <?php if ($review_count > 0): ?>
        <?php mysqli_data_seek($reviews, 0); ?>
        <?php while ($r = mysqli_fetch_assoc($reviews)): ?>
          <div class="review-item">
            <div class="review-header">
              <span class="review-user"><?= htmlspecialchars($r['username']) ?></span>
              <span class="review-stars">
                <?php
                  $userRating = (int)$r['rating'];
                  for ($i = 0; $i < $userRating; $i++) echo "<span class='star'>★</span>";
                  for ($i = $userRating; $i < 5; $i++) echo "<span class='star empty'>★</span>";
                ?>
              </span>
            </div>
            <div class="review-comment"><?= nl2br(htmlspecialchars($r['comment'])) ?></div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Chưa có đánh giá nào cho sản phẩm này.</p>
      <?php endif; ?>
    </div>
  </div>

  <?php if (isset($_SESSION['user_id'])): ?>
    <div class="review-form">
      <h3>Viết đánh giá</h3>
      <form method="POST" action="review.php">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

        <div class="form-group">
          <label>Chọn số sao:</label>
          <div class="star-rating">
            <input type="hidden" name="rating" id="rating-value" value="0">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <span class="star" data-value="<?= $i ?>">★</span>
            <?php endfor; ?>
          </div>
        </div>

        <div class="form-group">
          <label>Bình luận:</label>
          <textarea name="comment" rows="4" required></textarea>
        </div>

        <button type="submit">Gửi đánh giá</button>
      </form>
    </div>
  <?php else: ?>
    <p style="text-align:center; margin-top:20px;">
      <a href="login.php">Đăng nhập</a> để viết đánh giá.
    </p>
  <?php endif; ?>
</div>

<script>
  document.querySelectorAll('.star-rating .star').forEach(star => {
    star.addEventListener('click', function() {
      const value = this.getAttribute('data-value');
      document.getElementById('rating-value').value = value;

      document.querySelectorAll('.star-rating .star').forEach(s => {
        s.classList.remove('selected');
        if (s.getAttribute('data-value') <= value) {
          s.classList.add('selected');
        }
      });
    });
  });
</script>

</body>
</html>
