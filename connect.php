<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_site";

// Создаём соединение
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Проверяем соединение
if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
echo "Подключение успешно установлено";
?>