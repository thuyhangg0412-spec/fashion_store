<?php
session_start();
include 'config.php';

// Bắt buộc đăng nhập
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Bạn cần đăng nhập để gửi đánh giá.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và kiểm tra dữ liệu
    $user_id    = (int) $_SESSION['user_id'];
    $product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
    $rating     = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;
    $comment    = isset($_POST['comment']) ? trim($_POST['comment']) : '';

    // Kiểm tra đầu vào
    if ($product_id <= 0) {
        http_response_code(400);
        exit('Sản phẩm không hợp lệ.');
    }

    if ($rating < 1 || $rating > 5) {
        http_response_code(400);
        exit('Điểm đánh giá phải từ 1 đến 5.');
    }

    // Kiểm tra sản phẩm tồn tại và đang active
    $checkProduct = mysqli_prepare($conn, "SELECT id FROM products WHERE id = ? AND status = 'active'");
    mysqli_stmt_bind_param($checkProduct, 'i', $product_id);
    mysqli_stmt_execute($checkProduct);
    $res = mysqli_stmt_get_result($checkProduct);
    if (!$res || mysqli_num_rows($res) === 0) {
        http_response_code(404);
        exit('Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.');
    }
    mysqli_stmt_close($checkProduct);

    // Thêm đánh giá bằng prepared statement
    $stmt = mysqli_prepare($conn, "INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iiis', $user_id, $product_id, $rating, $comment);

    if (!mysqli_stmt_execute($stmt)) {
        // Bắt lỗi ràng buộc CSDL nếu có
        http_response_code(500);
        echo 'Gửi đánh giá thất bại: ' . htmlspecialchars(mysqli_error($conn));
        mysqli_stmt_close($stmt);
        exit;
    }

    mysqli_stmt_close($stmt);

    // Chuyển hướng về trang chi tiết sản phẩm
    header("Location: product_detail.php?id={$product_id}&review=success");
    exit;
}

// Nếu không phải POST, hiển thị form đơn giản để test (tùy chọn)
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi đánh giá</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="product-detail">
        <div class="product-review">
            <h3>Viết đánh giá</h3>
            <form method="POST" action="review.php">
                <input type="hidden" name="product_id" value="<?php echo isset($_GET['id']) ? (int)$_GET['id'] : 0; ?>">
                <div class="form-group">
                    <label>Chọn số sao:</label>
                    <div class="star-rating">
                        <input type="hidden" name="rating" id="rating-value" value="0" required>
                        <span class="star" data-value="1">★</span>
                        <span class="star" data-value="2">★</span>
                        <span class="star" data-value="3">★</span>
                        <span class="star" data-value="4">★</span>
                        <span class="star" data-value="5">★</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Bình luận:</label>
                    <textarea name="comment" rows="4" placeholder="Chia sẻ cảm nhận của bạn..."></textarea>
                </div>
                <button type="submit">Gửi đánh giá</button>
            </form>
        </div>
    </div>

    <script>
    // Sao tương tác
    document.querySelectorAll('.star-rating .star').forEach(star => {
        star.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            document.getElementById('rating-value').value = value;

            document.querySelectorAll('.star-rating .star').forEach(s => {
                s.classList.remove('selected');
                if (parseInt(s.getAttribute('data-value'), 10) <= parseInt(value, 10)) {
                    s.classList.add('selected');
                }
            });
        });
    });
    </script>
</body>
</html>
