<?php
$token = $_GET['token'] ?? '';

if (empty($token) || !file_exists("tokens/$token.txt")) {
    die("無効なまたは期限切れのリンクです。");
}

// メールを取得
$email = file_get_contents("tokens/$token.txt");

// 実際にはここでDBに登録済みフラグを立てる処理を実装
unlink("tokens/$token.txt"); // トークン無効化（1回限り）

header("Location: register_success.html");
exit;
?>
