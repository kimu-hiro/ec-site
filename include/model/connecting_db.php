<?php
// 使う側のファイル

require_once __DIR__ . '/../config/const.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pro = '';
    $option = [
        // エラーを喋らせる
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $option);
    print "つながりました";

    $box = $pdo->query('SELECT COUNT(*) FROM products;');
    $product_count = $box->fetchColumn();
    print $product_count;
} catch (PDOException $e) {
    print "つながりません：" . $e->getMessage();
}
