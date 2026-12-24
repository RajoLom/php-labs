<?php
header("Content-Type: text/html; charset=UTF-8");

$firstname = $_POST["firstname"] ?? "";
$lastname = $_POST["lastname"] ?? "";

if (!is_string($firstname) || !is_string($lastname)) {
    echo "Помилка: неправильний тип даних";
} elseif (trim($firstname) == "" || trim($lastname) == "") {
    echo "Помилка: заповніть всі поля";
} elseif (is_numeric($firstname) || is_numeric($lastname)) {
    echo "Помилка: ім'я та прізвище не можуть бути числами";
} else {
    echo "Привіт, " . htmlspecialchars($firstname) . " " . htmlspecialchars($lastname) . "!";
}

echo "<br><a href='index.html'>Назад</a>";

?>