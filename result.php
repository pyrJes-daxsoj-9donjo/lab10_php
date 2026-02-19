<?php require 'header.php'; ?>

<h2>Результаты отправки</h2>

<div class="result-box">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
        $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';

        echo '<h3>Спасибо, ' . $name . '! ❤️</h3>';
        echo '<p><strong>Ваш email:</strong> ' . $email . '</p>';
        echo '<p><strong>Сообщение:</strong><br>' . nl2br($message) . '</p>';
        echo '<p><em>Данные были отправлены методом POST и не видны в URL</em></p>';
    } else {
        echo '<p>Ошибка: данные не были отправлены.</p>';
    }
    ?>
    <p><a href="contact.php">← Вернуться к форме</a></p>
</div>

<?php require 'footer.php'; ?>