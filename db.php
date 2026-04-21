<?php
$host = 'localhost';
$dbname = 'my_site';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Устанавливаем режим ошибок и режим выборки по умолчанию
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // echo "Подключение успешно установлено"; // Для проверки
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>