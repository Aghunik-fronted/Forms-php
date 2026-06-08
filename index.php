<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь</title>
</head>
<body>
    <h1>📧 Обратная связь</h1>
    <form action="feedback.php" method="post">
        <p>
            <label for="name">Ваше имя:</label><br>
            <input type="text" id="name" name="name" required>
        </p>

        <p>
            <label for="email">Ваш Email:</label>
            <input type="text" id="email" name="email" required>
        </p>

        <p>
            <label for="subject">Тема:</label>
            <select name="subject" id="subject">
                <option value="Вопрос">Вопрос</option>
                <option value="Предложение">Предложение</option>
                <option value="Проблема">Проблема</option>
            </select>
        </p>

        <p>
            <label for="message">Сообщение:</label>
            <textarea name="message" id="message" rows="5" cols="40" required></textarea>
        </p>

        <p>
            <label for="rating">Оценка сайта:</label>
            <select name="rating" id="rating">
                <option value="5">Отлично (5)</option>
                <option value="4">Хорошо (4)</option>
                <option value="3">Нормально (3)</option>
                <option value="2">Плохо (2)</option>
                <option value="1">Ужасно (1)</option>
            </select>
        </p>

        <button type="submit">Отправить сообщение</button>
        <button type="reset">Очистить</button>
    </form>
</body>
</html>