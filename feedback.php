<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;

$clean_name = '';
$clean_email = '';
$clean_subject = '';
$clean_message = '';
$clean_rating = 5;

$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim((string)$_POST['subject']) : '';
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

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
    $clean_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $clean_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $clean_subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $clean_message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $clean_rating = $rating;

    $feedback_entry = [
        'name' => $name,
        'email' => $email,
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
    $json_data = json_encode($all_feedbacks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if (file_put_contents('feedbacks.txt', $json_data, LOCK_EX) !== false) {
        $success = true;
    } else {
        $errors[] = "Не удалось сохранить сообщение. Попробуйте позже.";
    }
 }

 function escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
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
            <h2 style="color: #155724; margin-top: 0;">✅ Спасибо за обращение, <?php echo $clean_name; ?>!</h2>
            <p>Ваше сообщение успешно получено администратором.</p>
            <hr>
            <p><strong>Ваш Email:</strong><?php echo $clean_email; ?></p>
            <p><strong>Тема:</strong> <?php echo $clean_subject; ?></p>
            <p><strong>Оценка:</strong> <?php echo str_repeat('⭐', $clean_rating); ?></p>
            <p><strong>Текст сообщения:</strong><br><?php echo nl2br($clean_message); ?></p>
        </div>
        <p><a href="index.php">← Написать еще одно сообщение</a></p>
    <?php else: ?>
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; max-width: 600px; color: #721c24; font-family: sans-serif;">
            <h2 style="margin-top: 0;">❌ Ошибка отправки формы</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo escape($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="index.php" style="color: #721c24; font-weight: bold;">Вернуться назад и исправить</a></p>
        </div>
    <?php endif; ?>
</body>
</html>