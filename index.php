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
    <link rel="stylesheet" href="assets/css/giaodien.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" aria-current="page">Trang chủ</a>
            <a href="about.php">Giới thiệu</a>
        </nav>
        <div>
            <h1>Bài tập thực hành Lập trình Web</h1>
            <p class="mo-ta"><?= htmlspecialchars($name) ?></p>
        </div>
    </header>
    <main>
        <h2>Danh sách bài tập</h2>
        <ul class="ds-buoi">
            <?php $so = 1; ?>
            <?php foreach ($buoi as $folder => $label): ?>
                <li>
                    <a href="<?= $folder ?>/" aria-label="<?= $label ?>">
                        <span class="so"><?= sprintf('%02d', $so++) ?></span>
                        <span><?= $label ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="phien-ban">PHP phiên bản: <strong><?= PHP_VERSION ?></strong></p>
    </main>
    <footer>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?></footer>
</body>
</html>