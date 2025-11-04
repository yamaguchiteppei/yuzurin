<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>メッセージ一覧</title>
<link rel="stylesheet" href="style/message_list.css">
</head>

<body>
    <header>
        <nav class="menu">
            <button onclick="location.href='book_list.php'">出品</button>
            <button class="active">メッセージ</button>
            <button onclick="location.href='login.php'">ログイン</button>
            <button onclick="location.href='profile.php'">プロフィール</button>
        </nav>
    </header>

    <div class="message-container">
        <!-- 左側：出品情報一覧 -->
        <div class="book-list">
            <div class="book-item">
                <div class="book-icon blue"></div>
                <div class="book-info">
                    <p><b>出品者名:</b> Unknown</p>
                    <p><b>教科書名:</b> PBLⅡ用教材</p>
                </div>
                <img src="https://i.imgur.com/vqK7lqF.png" alt="book" class="book-img">
            </div>
