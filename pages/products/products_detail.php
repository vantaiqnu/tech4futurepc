<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/config/config.php';

// Hàm định dạng giá sang kiểu tiền Việt, ví dụ: 15000000 -> 15.000.000đ.
function formatPriceVnd(int|float|null $price): string
{
    if ($price === null) {
        return '';
    }
    // Cấu trúc: number_format($num, $decimals, $decimal_separator, $thousands_separator)
    // Ở đây: không có phần thập phân, dùng dấu phẩy cho phần thập phân và dấu chấm để tách hàng nghìn.
    return number_format((float)$price, 0, ',', '.') . 'đ';
    //Thêm ký tự 'đ' vào cuối để biểu thị đơn vị tiền Việt Nam. Ví dụ: 15000000 sẽ được định dạng thành "15.000.000đ".
}

// Lấy id sản phẩm từ URL, nếu không hợp lệ thì dùng giá trị mặc định.
$idSp = filter_input(INPUT_GET, 'idSP', FILTER_VALIDATE_INT);
//INPUT_GET là hằng số xác định rằng chúng ta đang lấy dữ liệu từ biến toàn cục $_GET, tức là từ chuỗi truy vấn của URL.
if (!$idSp || $idSp < 1) {
    $idSp = 1;
}
//filter_input() với FILTER_VALIDATE_INT sẽ trả về false nếu idSP không phải là một số nguyên hợp lệ. 
//Nếu idSP không tồn tại hoặc không hợp lệ, chúng ta sẽ gán giá trị mặc định là 1 để tránh lỗi khi truy vấn cơ sở dữ liệu sau này. 
//Điều này giúp đảm bảo rằng trang sản phẩm vẫn có thể hiển thị thông tin sản phẩm mặc dù idSP không được cung cấp hoặc không hợp lệ trong URL.

//===============================================

// Truy vấn thông tin chính của sản phẩm từ cơ sở dữ liệu.
$productStmt = $pdo->prepare('SELECT idSP, tenSP, chiTietSP, gia, giaKM, hinhAnh FROM SanPham WHERE idSP = :idSP LIMIT 1');
$productStmt->execute([':idSP' => $idSp]);
$product = $productStmt->fetch();

if (!$product) {
    http_response_code(404);
    exit('Khong tim thay san pham.');
}

/*
$pdo->prepare(...)
Chuẩn bị một câu lệnh SQL để truy vấn dữ liệu.
Cách này an toàn hơn vì có dùng tham số :idSP, tránh lỗi và giảm nguy cơ SQL injection.

SELECT idSP, tenSP, chiTietSP, gia, giaKM, hinhAnh FROM SanPham
Lấy các cột cần thiết của sản phẩm từ bảng SanPham.

WHERE idSP = :idSP
Chỉ lấy sản phẩm có mã đúng bằng giá trị idSP được truyền vào.

LIMIT 1
Chỉ lấy đúng 1 bản ghi, vì idSP là duy nhất.

$productStmt->execute([':idSP' => $idSp]);
Gán giá trị thật của biến $idSp vào tham số :idSP rồi thực thi câu lệnh SQL.

$productStmt->fetch();
Lấy ra một dòng dữ liệu đầu tiên từ kết quả truy vấn.

if (!$product)
Nếu không có dữ liệu nào được trả về, nghĩa là không tìm thấy sản phẩm.

http_response_code(404);
Trả về mã lỗi 404, tức là “không tìm thấy”.

exit('Khong tim thay san pham.');
Dừng chương trình và in ra thông báo lỗi.
*/



// Lấy danh sách thông số kỹ thuật để hiển thị bên dưới phần mô tả sản phẩm.
$specStmt = $pdo->prepare('SELECT tenThongSo, giaTri FROM thongso WHERE idSP = :idSP ORDER BY id ASC');
$specStmt->execute([':idSP' => (int)$product['idSP']]);
$specs = $specStmt->fetchAll();

// Chuẩn hóa đường dẫn ảnh sản phẩm; nếu không có ảnh thì dùng ảnh mặc định.
$img = trim((string)($product['hinhAnh'] ?? ''));
if ($img === '') {
    $img = '../../assets/images/products/no-image.png';
} elseif (str_starts_with($img, 'assets/')) {
    $img = '../../' . ltrim($img, '/');
} elseif (!preg_match('/^https?:\/\//i', $img) && !str_starts_with($img, '../../assets/')) {
    $img = '../../assets/images/products/' . ltrim($img, '/');
}

$gia = isset($product['gia']) ? (float)$product['gia'] : 0;
$giaKm = isset($product['giaKM']) && $product['giaKM'] !== null ? (float)$product['giaKM'] : null;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string)$product['tenSP']) ?> - Tech4Future</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/products.css">
</head>

<body>
<?php
// Nạp header dùng chung để giữ giao diện nhất quán toàn site.
$basePath = '../../';
$showTopBar = true;
$showNavCat = true;
require __DIR__ . '/../../app/includes/header.php';
?>

    <div class="container">

        <div class="product">

            <div class="product-image">
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars((string)$product['tenSP']) ?>">
            </div>

            <div class="product-info">

                <div class="product-name">
                    <?= htmlspecialchars((string)$product['tenSP']) ?>
                </div>

                <div class="price">
                    <!-- Nếu có giá khuyến mãi thì hiển thị giá gốc gạch ngang và giá mới. -->
                    <?php if ($giaKm !== null): ?>
                        <span style="text-decoration: line-through; color: #777; font-size: 18px; margin-right: 8px;"><?= htmlspecialchars(formatPriceVnd($gia)) ?></span>
                        <span><?= htmlspecialchars(formatPriceVnd($giaKm)) ?></span>
                    <?php else: ?>
                        <span><?= htmlspecialchars(formatPriceVnd($gia)) ?></span>
                    <?php endif; ?>
                </div>

                <p>
                    <?= htmlspecialchars((string)($product['chiTietSP'] ?? '')) ?>
                </p>
                <a href="../thanh-toan.php">
                    <button class="buy-btn">Mua ngay</button>
                </a>
                <a href="../cart.php">
                    <button class="btn-cart">Thêm vào giỏ hàng</button>
                </a>
            </div>
        </div>

        <div class="spec">

            <h2>Thông số kỹ thuật</h2>

            <table>
                <!-- Lặp qua từng thông số; nếu không có dữ liệu thì hiển thị thông báo thay thế. -->
                <?php if ($specs): ?>
                    <?php foreach ($specs as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)($row['tenThongSo'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string)($row['giaTri'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">Chưa có dữ liệu thông số cho sản phẩm này.</td>
                    </tr>
                <?php endif; ?>
            </table>

        </div>

    </div>
<?php
$showZaloFloat = false;
require __DIR__ . '/../../app/includes/footer.php';
?>
</body>

</html>