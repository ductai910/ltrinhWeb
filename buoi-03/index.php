<?php
session_start();

$topics = ['support' => 'Hỗ trợ kỹ thuật', 'study' => 'Tư vấn học tập', 'other' => 'Khác'];
$data   = ['name' => '', 'email' => '', 'topic' => '', 'message' => ''];
$errors = [];

// Mã hóa chữ trước khi in ra HTML (chống XSS)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lấy một ô từ form và cắt khoảng trắng
function getInput(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Kiểm tra dữ liệu, trả về danh sách lỗi
function validateContact(array $data, array $topics): array
{
    $errors = [];
    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ.';
    }
    if (!isset($topics[$data['topic']])) {
        $errors['topic'] = 'Vui lòng chọn một chủ đề.';
    }
    $length = mb_strlen($data['message'], 'UTF-8');
    if ($length < 10 || $length > 500) {
        $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }
    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $key) {
        $data[$key] = getInput($key);
    }
    $errors = validateContact($data, $topics);

    if (!$errors) {
        $_SESSION['flash'] = 'Gửi liên hệ thành công!';
        header('Location: ' . basename(__FILE__));
        exit;
    }
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Liên hệ</title>
<style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; padding: 32px 16px; background: radial-gradient(circle at top left, #312e81, #0f172a 60%); color: #e2e8f0; font-family: "Segoe UI", Arial, sans-serif; }
    .envelope { max-width: 820px; margin: auto; }
    form { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; padding: 32px; background: #1e293b; border: 1px solid #334155; border-radius: 20px; box-shadow: 0 24px 60px rgba(0,0,0,.45); }
    h1 { grid-column: 1 / -1; margin: 0; font-size: 28px; color: #5eead4; }
    .left { display: flex; flex-direction: column; }
    label, legend { display: block; margin-bottom: 6px; font-weight: 600; }
    input[type=text], input[type=email], textarea { width: 100%; padding: 12px; border: 1px solid #475569; border-radius: 10px; background: #0f172a; color: #e2e8f0; font: inherit; }
    textarea { flex: 1; min-height: 220px; resize: vertical; }
    input:focus, textarea:focus { outline: 2px solid #5eead4; }
    .field { margin-bottom: 16px; }
    fieldset { border: 0; margin: 0 0 16px; padding: 0; }
    .chip { display: inline-block; margin: 0 6px 8px 0; padding: 8px 12px; border: 1px solid #475569; border-radius: 999px; font-weight: normal; cursor: pointer; }
    .chip:has(input:checked) { background: #134e4a; border-color: #5eead4; }
    input[type=radio] { accent-color: #5eead4; }
    .error { margin-top: 4px; color: #fca5a5; font-size: 14px; }
    button { width: 100%; padding: 14px; border: 0; border-radius: 10px; background: #5eead4; color: #0f172a; font: 700 16px "Segoe UI", Arial, sans-serif; cursor: pointer; }
    .success { max-width: 820px; margin: 0 auto 16px; padding: 14px; border-radius: 10px; background: #134e4a; text-align: center; }
    @media (max-width: 640px) { form { grid-template-columns: 1fr; padding: 20px; } }
</style>
</head>
<body>
<?php if ($flash): ?>
    <div class="success"><?= e($flash) ?></div>
<?php endif; ?>

<div class="envelope">
<form method="post" novalidate>
    <h1>Liên hệ với chúng tôi</h1>

    <div class="left">
        <label for="message">Nội dung</label>
        <textarea id="message" name="message"><?= e($data['message']) ?></textarea>
        <div class="error"><?= e($errors['message'] ?? '') ?></div>
    </div>

    <div class="right">
        <div class="field">
            <label for="name">Họ tên</label>
            <input type="text" id="name" name="name" value="<?= e($data['name']) ?>">
            <div class="error"><?= e($errors['name'] ?? '') ?></div>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($data['email']) ?>">
            <div class="error"><?= e($errors['email'] ?? '') ?></div>
        </div>

        <fieldset>
            <legend>Chủ đề</legend>
            <?php foreach ($topics as $value => $text): ?>
                <label class="chip">
                    <input type="radio" name="topic" value="<?= e($value) ?>" <?= $data['topic'] === $value ? 'checked' : '' ?>>
                    <?= e($text) ?>
                </label>
            <?php endforeach; ?>
            <div class="error"><?= e($errors['topic'] ?? '') ?></div>
        </fieldset>

        <button type="submit">Gửi liên hệ</button>
    </div>
</form>
</div>
</body>
</html>