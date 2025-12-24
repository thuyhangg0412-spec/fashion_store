<?php
// footer.php
?>
<footer class="site-footer">
  <p>&copy; <?php echo date("Y"); ?> <strong>VELVET PULSE Store</strong> — Thời trang dành cho bạn</p>
</footer>
</body>
</html>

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

.site-footer {
  margin-top: 40px;
  padding: 20px;
  background: var(--primary);
  color: var(--text-dark);
  text-align: center;
  font-size: 14px;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.site-footer strong {
  font-weight: 600;
}
</style>
