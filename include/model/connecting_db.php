<?php
function connecting_db()
{
    // 使う側のファイル
    require_once __DIR__ . '/../config/const.php';


    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $option = [
        // エラーを喋らせる
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $option);
    return $pdo;
}
