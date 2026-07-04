<?php
//1.  DB接続します
try {
  //Password:MAMP='root',XAMPP=''
 $pdo = new PDO('mysql:dbname=gs_kadai;charset=utf8;host=localhost', 'root', '');
} catch (PDOException $e) {
  exit('DBConnectError'.$e->getMessage());
}

//２．データ取得SQL作成
$stmt = $pdo->prepare('SELECT * FROM gs_bm_table ORDER BY create_on DESC');
$status = $stmt->execute();

//３．データ表示
$view="";
if ($status==false) {
    //execute（SQL実行時にエラーがある場合）
  $error = $stmt->errorInfo();
  exit("ErrorQuery:".$error[2]);

}else{
  //Selectデータの数だけ自動でループしてくれる
  //FETCH_ASSOC=http://php.net/manual/ja/pdostatement.fetch.php
  while( $result = $stmt->fetch(PDO::FETCH_ASSOC)){
        $view .= '<article class="bookmark-item">';
        $view .= '<div class="bookmark-meta"><i class="fas fa-clock"></i> ' . htmlspecialchars($result['create_on'], ENT_QUOTES, 'UTF-8') . '</div>';
        $view .= '<h2 class="bookmark-title">' . htmlspecialchars($result['book_name'], ENT_QUOTES, 'UTF-8') . '</h2>';
        $view .= '<p class="bookmark-comment">' . nl2br(htmlspecialchars($result['book_comment'], ENT_QUOTES, 'UTF-8')) . '</p>';
        $view .= '<a class="bookmark-url" href="' . htmlspecialchars($result['book_url'], ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">';
        $view .= '<i class="fas fa-arrow-up-right-from-square"></i> 詳細ページを開く';
        $view .= '</a>';
        $view .= '</article>';
  }

}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマーク一覧</title>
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
                <i class="fas fa-book-open-reader"></i>
                ブックマーク一覧
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-plus"></i>
                新規登録
            </a>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <main class="main-container">
        <div class="content-card">
            <h1 class="page-title">ブックマーク一覧</h1>
            <p class="page-subtitle">保存した本のメモを新しい順に表示しています</p>
            
            <div class="data-container">
                 <?php if(empty($view)): ?>
                    <!-- もし $view データがない場合の表示 -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <p>まだデータがありません</p>
                        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #999;">
                            最初のブックマークを登録してみましょう！
                        </p>
                    </div>
                <?php else: ?>
                    <!-- もし $view データが存在する場合 -->
                   <?= $view ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>

</html>
