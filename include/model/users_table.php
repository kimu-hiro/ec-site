<?php
require_once __DIR__ . '/connecting_db.php';

function find_user($user_name)
{
    $pdo = connecting_db();
    $sql = "SELECT * FROM users WHERE user_name = 'wantanmen'";
    $statement = $pdo->query($sql);
    return $statement->fetch();
}
