<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Giỏ hàng - Tech4Future</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../assets/css/cart.css" />
  
</head>
<body>
<?php
$basePath = '../';
$showTopBar = true;
$showNavCat = false;
require __DIR__ . '/../app/includes/header.php';
?>

  <div class="container cart-page">
    <h1 class="cart-title">Giỏ hàng của bạn</h1>

    <!-- Có sản phẩm -->
    <div class="cart-layout">

      <div class="cart-items-container">

        <!-- Item 1 -->
        <div class="cart-item">
          <img src="https://i.pcmag.com/imagery/articles/01oN03DkhXp3JIj5jBahM9G-1.fit_lim.size_1050x.jpg"
               alt="Alienware Area-51" class="cart-item-image">
          <div class="cart-item-info">
            <div class="cart-item-name">Alienware Area-51 Gaming Laptop RTX 50 Series</div>
            <div class="cart-item-price">49.990.000 ₫</div>
            <div class="cart-quantity">
              <button class="qty-control">-</button>
              <input type="number" value="1" min="1" class="qty-input">
              <button class="qty-control">+</button>
            </div>
          </div>
          <i class="fas fa-trash-alt cart-item-remove"></i>
        </div>

        <!-- Item 2 -->
        <div class="cart-item">
          <img src="https://images.unsplash.com/photo-1587202372634-32705e3bf49c"
               alt="PC RGB Custom" class="cart-item-image">
          <div class="cart-item-info">
            <div class="cart-item-name">PC Gaming RGB Custom Build Ryzen 7 + RTX 4080</div>
            <div class="cart-item-price">42.990.000 ₫</div>
            <div class="cart-quantity">
              <button class="qty-control">-</button>
              <input type="number" value="1" min="1" class="qty-input">
              <button class="qty-control">+</button>
            </div>
          </div>
          <i class="fas fa-trash-alt cart-item-remove"></i>
        </div>

      </div>

      <!-- Tổng kết -->
      <div class="cart-summary">
        <div class="summary-title">Tóm tắt đơn hàng</div>

        <div class="summary-line">
          <span>Tạm tính (2 sản phẩm)</span>
          <span>92.980.000 ₫</span>
        </div>
        <div class="summary-line">
          <span>Phí vận chuyển</span>
          <span>50.000 ₫</span>
        </div>
        <div class="summary-line summary-total">
          <span>Tổng cộng</span>
          <span>93.030.000 ₫</span>
        </div>

        <button class="btn-checkout">Tiến hành thanh toán</button>
      </div>

    </div>

    <!-- Giỏ trống (bỏ comment nếu cần hiển thị) -->
    <!--
    <div class="empty-cart-message">
      <i class="far fa-shopping-cart empty-cart-icon"></i>
      <h2>Giỏ hàng của bạn đang trống</h2>
      <p>Hãy thêm sản phẩm yêu thích để tiếp tục mua sắm nhé!</p>
      <a href="index.html" class="btn btn-detail" style="margin-top:20px; padding:14px 40px;">Tiếp tục mua sắm</a>
    </div>
    -->

  </div>

<?php
$showZaloFloat = false;
require __DIR__ . '/../app/includes/footer.php';
?>
</body>
</html>
