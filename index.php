<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマークアプリ - 登録</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- 装飾要素 -->
    <div class="decoration"></div>
    <div class="decoration"></div>

    <!-- ヘッダー -->
    <header class="header">
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fas fa-book-open"></i>
                BookMark
            </a>
            <a href="select.php" class="nav-link">
                <i class="fas fa-list"></i>
                ブックマーク一覧
            </a>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <main class="main-container form-page">
        <div class="form-card">
            <h1 class="form-title">ブックマークアプリ</h1>
            <p class="form-subtitle">気になる本やおすすめの本を保存しましょう</p>
            
            <form method="POST" action="insert.php">
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-user"></i> 書籍名
                    </label>
                    <input type="text" id="name" name="book_name" class="form-input" placeholder="例：罪と罰" required>
                </div>

                <div class="form-group">
                    <label for="url" class="form-label">
                        <i class="fas fa-link"></i> 書籍URL
                    </label>
                    <input type="url" id="url" name="book_url" class="form-input" placeholder="例：https://www.test.co.jp/xxx" required>
                </div>

                <div class="form-group">
                    <label for="content" class="form-label">
                        <i class="fas fa-comment"></i> 書籍コメント
                    </label>
                    <textarea id="content" name="book_comment" class="form-textarea" placeholder="読んだきっかけやおすすめポイントを書いてください" required></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i>
                    登録する
                </button>
            </form>
        </div>
    </main>
</body>

</html>
