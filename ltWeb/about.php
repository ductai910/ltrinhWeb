<?php
$pageTitle = 'Giới thiệu bản thân';
$name  = 'Nguyễn Đức Tài';
$mssv  = '225002034';
$class = 'CNTT D2025B';
$email = 'ngductai0910@gmail.com';
$intro = 'Em là sinh viên năm 2 đang theo chuyên ngành Công Nghệ Thông Tin,là học sinh lớp CNTT D2025B khoa ToánCNTT.';

$skills = ['HTML/CSS', 'PHP', 'MySQL', 'Git/GitHub'];

$projects = [
    [
        'name' => 'Hệ thống quản lý khóa học và đăng ký học phần (Nhóm 2)',
        'desc' => 'Website PHP & MySQL cho phép sinh viên đăng ký học phần, quản trị viên quản lý khóa học. Vai trò: [thiết kế CSDL / làm giao diện / viết chức năng đăng ký...].',
        'link' => 'https://github.com/ductai910/ltWeb',
    ],
    [
        'name' => 'Bài tập thực hành Lập trình Web (9 buổi)',
        'desc' => 'Các bài thực hành HTML, CSS, PHP, MySQL trong học phần.',
        'link' => 'https://github.com/ductai910/ltWeb',
    ],
];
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
        <h1><?= htmlspecialchars($name) ?></h1>
        <nav>
            <a href="index.php">Trang chủ</a>
            <a href="about.php">Giới thiệu</a>
        </nav>
    </header>
    <main>
        <h2>Thông tin cá nhân</h2>
        <ul>
            <li>MSSV: <?= htmlspecialchars($mssv) ?></li>
            <li>Lớp: <?= htmlspecialchars($class) ?></li>
            <li>Email: <?= htmlspecialchars($email) ?></li>
        </ul>
        <p><?= htmlspecialchars($intro) ?></p>

        <h2>Kỹ năng</h2>
        <ul>
            <?php foreach ($skills as $s): ?><li><?= htmlspecialchars($s) ?></li><?php endforeach; ?>
        </ul>

        <h2>Các dự án đã làm</h2>
        <?php foreach ($projects as $p): ?>
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p><?= htmlspecialchars($p['desc']) ?></p>
            <p><a href="<?= htmlspecialchars($p['link']) ?>">Xem dự án</a></p>
        <?php endforeach; ?>
    </main>
    <footer>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?></footer>
</body>
</html>
