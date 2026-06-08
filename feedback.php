<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$rating = isset($_POST['rating']) ? trim($_POST['rating']) : 0;

if (empty($name)) {
    $errors[] = "Поле 'Имя' не должно быть пустым.";
 } elseif (mb_strlen($name, 'UTF-8') > 50) {
    $errors[] = "Имя слишком длинное (максимум 50 символов).";
 }

 if (empty($email)) {
    $errors[] = "Поле 'Email' не должно быть пустым.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Введите корректный адрес электронной почты.";
}

 if (empty($message)) {
    $errors[] = "Поле 'Сообщение' не должно быть пустым.";
 } elseif (mb_strlen($message, 'UTF-8') > 1000) {
    $errors[] = "Сообщение слишком длинное (максимум 1000 символов).";
 }

 if ($rating < 1 || $rating > 5) {
    $rating = 5;
 }

 if (empty($errors)) {
    $feedback_entry = [
        'name' => $name,
        'emal' => $email,
        'subject' => $subject,
        'message' => $message,
        'rating' => $rating,
        'ip' => $_SERVER['REMOTE_ADDR'],
        'created_at' => date('Y-m-d H:i:s')
    ];

    $all_feedbacks = [];

    if (file_exists('feedbacks.txt')) {
        $file_content = file_get_contents('feedbacks.txt');
        if (!empty($file_content)) {
            $all_feedbacks = json_decode($file_content, true) ?? [];
         }
    }

    $all_feedbacks[] = $feedback_entry;
    file_put_contents('feedbacks.txt', json_encode($all_feedbacks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $success = true;
 }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат отправки</title>
</head>
<body>
    <?php if ($success): ?>
        <div style="background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; max-width: 600px; font-family: sans-serif;">
            <h2 style="color: #155724; margin-top: 0;">✅ Спасибо за обращение, <?php echo htmlspecialchars($name); ?>!</h2>
            <p>Ваше сообщение успешно получено администратором.</p>
            <hr>
            <p><strong>Ваш Email:</strong><?php echo htmlspecialchars($email); ?></p>
            <p><strong>Тема:</strong> <?php echo htmlspecialchars($subject); ?></p>
            <p><strong>Оценка:</strong> <?php echo str_repeat('⭐', $rating); ?></p>
            <p><strong>Текст сообщения:</strong><br><?php echo nl2br(htmlspecialchars($message)); ?></p>
        </div>
        <p><a href="index.php">← Написать еще одно сообщение</a></p>
    <?php else: ?>
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; max-width: 600px; color: #721c24; font-family: sans-serif;">
            <h2 style="margin-top: 0;">❌ Ошибка отправки формы</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="index.php" style="color: #721c24; font-weight: bold;">Вернуться назад и исправить</a></p>
        </div>
    <?php endif; ?>
</body>
</html>