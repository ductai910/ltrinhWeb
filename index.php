<?php
$pageTitle = 'Trang chủ';
$name = 'Nguyễn Đức Tài';
$buoi = [];
for ($i = 1; $i <= 9; $i++) {
    $folder = sprintf('buoi-%02d', $i);
    $buoi[$folder] = sprintf('Buổi %d', $i);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | <?= htmlspecialchars($name) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Bài tập thực hành Lập trình Web</h1>
        <nav>
            <a href="index.php">Trang chủ</a>
            <a href="about.php">Giới thiệu</a>
        </nav>
    </header>
    <main>
        <h2>Danh sách bài tập</h2>
        <ul>
            <?php foreach ($buoi as $folder => $label): ?>
                <li><a href="<?= $folder ?>/"><?= $label ?></a></li>
            <?php endforeach; ?>
        </ul>
        <p>PHP phiên bản: <strong><?= PHP_VERSION ?></strong></p>
    </main>
    <footer>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?></footer>
</body>
</html>
