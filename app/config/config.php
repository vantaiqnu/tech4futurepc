<?php
declare(strict_types=1);

/**
 * Database config - Kết nối trực tiếp tới MySQL của XAMPP (local)
 *
 * Lưu ý: file này chỉ dùng cho môi trường phát triển với XAMPP.
 * Nếu bạn deploy lên server khác, hãy thay giá trị tương ứng.
 *
 * Thông tin kết nối mặc định XAMPP:
 *  - Host: 127.0.0.1
 *  - Port: 3306
 *  - DB name: tech_4_future
 *  - User: root
 *  - Password: (để trống)
 */

// Chỉ kết nối với XAMPP local - sửa các giá trị bên dưới nếu cần
$dbHost = '127.0.0.1';
$dbPort = '3306';
$dbName = 'tech_4_future';
$dbUser = 'root';
$dbPass = '';

// DSN cho PDO
$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    // Không lộ chi tiết lỗi ở giao diện người dùng
    http_response_code(500);
    exit('Không thể kết nối tới database XAMPP.');
}

// Nếu cần, có thể bật dòng sau để debug kết nối (chỉ khi đang dev):
// var_dump($dsn, $dbUser, $dbPass); exit;

?>
