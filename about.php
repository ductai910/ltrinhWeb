<?php
$pageTitle = 'Giới thiệu bản thân';
$name  = 'Nguyễn Đức Tài';
$mssv  = '225002034';
$class = 'CNTT D2025B';
$email = 'ngductai0910@gmail.com';
$intro = 'Em là sinh viên năm 2 đang theo chuyên ngành Công nghệ Thông tin, lớp CNTT D2025B, khoa Toán - CNTT.';

$skills = ['HTML/CSS', 'PHP', 'MySQL', 'Git/GitHub'];

$projects = [
    [
        'name' => 'Hệ thống quản lý khóa học và đăng ký học phần (Nhóm 2)',
        'desc' => 'Website PHP & MySQL cho phép sinh viên đăng ký học phần, quản trị viên quản lý khóa học.',
        'link' => 'https://github.com/dangducthai/studenthub',
    ],
    [
        'name' => 'Bài tập thực hành Lập trình Web (9 buổi)',
        'desc' => 'Các bài thực hành HTML, CSS, PHP, MySQL trong học phần.',
        'link' => 'https://github.com/ductai910/ltrinhWeb',
    ],
];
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
            <a href="index.php">Trang chủ</a>
            <a href="about.php" aria-current="page">Giới thiệu</a>
        </nav>
        <div>
            <h1><?= htmlspecialchars($name) ?></h1>
            <p class="mo-ta">Sinh viên Công nghệ Thông tin, lớp <?= htmlspecialchars($class) ?></p>
        </div>
    </header>
    <main class="hai-cot">
        <aside class="ho-so">
            <dl>
                <dt>MSSV</dt><dd><?= htmlspecialchars($mssv) ?></dd>
                <dt>Lớp</dt><dd><?= htmlspecialchars($class) ?></dd>
                <dt>Email</dt><dd><a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></dd>
            </dl>
            <h2>Kỹ năng</h2>
            <ul class="ky-nang">
                <?php foreach ($skills as $s): ?><li><?= htmlspecialchars($s) ?></li><?php endforeach; ?>
            </ul>
        </aside>

        <section>
            <p class="loi-gioi-thieu"><?= htmlspecialchars($intro) ?></p>
            <h2>Các dự án đã làm</h2>
            <?php foreach ($projects as $p): ?>
                <article class="du-an">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p><?= htmlspecialchars($p['desc']) ?></p>
                    <a href="<?= htmlspecialchars($p['link']) ?>">Xem dự án trên GitHub</a>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    <footer>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?></footer>
</body>
</html>