<?php require 'header.php'; ?>

<h2>Поиск по сайту</h2>

<form method="get" action="index.php" class="search-box">
    <input type="text" name="q" placeholder="Введите запрос..." 
           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
    <button type="submit">🔍 Найти</button>
</form>

<?php
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $query = htmlspecialchars($_GET['q']);
    echo '<div class="result-box">';
    echo '<h3>Результаты поиска для: "' . $query . '"</h3>';
    echo '<p>Вы искали: <strong>' . $query . '</strong></p>';
    echo '<p>(Это демонстрация работы GET-запроса)</p>';
    echo '</div>';
}
?>

<?php require 'footer.php'; ?>