<?php
$students = [
    ['name' => 'Nguyễn Đức Tài',  'class' => 'CNTTB', 'a11' => 8.5, 'a12' => 9.0, 'a2' => 8.0],
    ['name' => 'Nguyễn Văn Dương',  'class' => 'CNTTB', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.5],
    ['name' => 'Trần Nguyên Vũ', 'class' => 'CNTTB', 'a11' => 5.0, 'a12' => 6.0, 'a2' => 5.5],
    ['name' => 'Đặng Đức Thái',  'class' => 'CNTTB', 'a11' => 9.0, 'a12' => 8.0, 'a2' => 9.5],
    ['name' => 'Nguyễn Tiến Dũng', 'class' => 'CNTTB', 'a11' => 4.0, 'a12' => 5.0, 'a2' => 3.5],
];

function tinhDiemTongKet($a11, $a12, $a2)
{
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoai($diem)
{
    if ($diem >= 8) {
        return 'Giỏi';
    } elseif ($diem >= 6.5) {
        return 'Khá';
    } elseif ($diem >= 5) {
        return 'Trung bình';
    }
    return 'Không đạt'; 
}
function e($chuoi)
{
    return htmlspecialchars($chuoi, ENT_QUOTES, 'UTF-8');
}

$input  = ['name' => '', 'class' => '', 'a11' => '', 'a12' => '', 'a2' => ''];
$errors = [];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($input as $key => $value) {
        $raw = $_POST[$key] ?? '';
        $input[$key] = is_string($raw) ? trim($raw) : '';
    }
    if ($input['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    } elseif (!preg_match('/^[\p{L}\p{M} ]{2,50}$/u', $input['name'])) {
        $errors['name'] = 'Họ tên dài 2-50 ký tự, chỉ gồm chữ cái và khoảng trắng.';
    }
    if ($input['class'] === '') {
        $errors['class'] = 'Vui lòng nhập lớp.';
    } elseif (!preg_match('/^[\p{L}\p{M}0-9 ._-]{1,20}$/u', $input['class'])) {
        $errors['class'] = 'Lớp tối đa 20 ký tự, gồm chữ, số, dấu cách, . _ -';
    }
    $labels = ['a11' => 'A11', 'a12' => 'A12', 'a2' => 'A2'];
    foreach ($labels as $key => $label) {
        $diem = str_replace(',', '.', $input[$key]);
        if ($diem === '') {
            $errors[$key] = "Vui lòng nhập điểm $label.";
        } elseif (!is_numeric($diem)) {
            $errors[$key] = "Điểm $label phải là số.";
        } elseif ($diem < 0 || $diem > 10) {
            $errors[$key] = "Điểm $label phải từ 0 đến 10.";
        } else {
            $input[$key] = $diem;
        }
    }
    if (empty($errors)) {
        $tong = tinhDiemTongKet((float)$input['a11'], (float)$input['a12'], (float)$input['a2']);
        $result = ['name' => $input['name'], 'total' => $tong, 'rank' => phanLoai($tong)];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body  { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 16px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        th    { background: #eee; }
        label { display: block; margin-top: 10px; }
        input { padding: 6px; width: 250px; }
        button { margin-top: 12px; padding: 8px 20px; }
        .error  { color: #c00; font-size: 14px; }
        .result { margin-top: 20px; padding: 12px; border: 1px solid #2a7; }
    </style>
</head>
<body>
    <h2>Danh sách sinh viên</h2>
    <table>
        <tr>
            <th>STT</th><th>Họ tên</th><th>Lớp</th>
            <th>A11 (30%)</th><th>A12 (30%)</th><th>A2 (40%)</th>
            <th>Tổng kết</th><th>Phân loại</th>
        </tr>
        <?php foreach ($students as $i => $sv): ?>
            <?php $tong = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($sv['name']) ?></td>
                <td><?= e($sv['class']) ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><?= $tong ?></td>
                <td><?= phanLoai($tong) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h2>Nhập thông tin sinh viên</h2>
    <form method="post" action="">
        <?php
        $fields = [
            'name'  => 'Họ tên',
            'class' => 'Lớp',
            'a11'   => 'Điểm A11',
            'a12'   => 'Điểm A12',
            'a2'    => 'Điểm A2',
        ];
        ?>
        <?php foreach ($fields as $key => $label): ?>
            <label for="<?= $key ?>"><?= $label ?></label>
            <input type="text" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($input[$key]) ?>">
            <?php if (isset($errors[$key])): ?>
                <div class="error"><?= e($errors[$key]) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <br>
        <button type="submit">Xem kết quả</button>
    </form>

    <?php if ($result !== null): ?>
        <div class="result">
            <p>Họ tên: <strong><?= e($result['name']) ?></strong></p>
            <p>Điểm tổng kết: <strong><?= $result['total'] ?></strong></p>
            <p>Phân loại: <strong><?= $result['rank'] ?></strong></p>
        </div>
    <?php endif; ?>

</body>
</html>
