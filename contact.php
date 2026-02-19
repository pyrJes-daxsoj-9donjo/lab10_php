<?php require 'header.php'; ?>

<h2>Обратная связь</h2>

<form method="post" action="result.php">
    <label>Ваше имя:</label>
    <input type="text" name="name" required>

    <label>Ваш email:</label>
    <input type="email" name="email" required>

    <label>Сообщение:</label>
    <textarea name="message" rows="5" required></textarea>

    <button type="submit">📨 Отправить</button>
</form>

<?php require 'footer.php'; ?>