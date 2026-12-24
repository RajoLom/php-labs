<?php
header("Content-Type: text/html; charset=UTF-8");

if (!empty($_POST["text"])) {
    file_put_contents("log.txt", $_POST["text"] . PHP_EOL, FILE_APPEND);
}
?>
<meta charset="UTF-8">
<h2>Вміст файлу log.txt</h2>
<?php
if (file_exists("log.txt")) {
    echo nl2br(htmlspecialchars(file_get_contents("log.txt")));
} else {
    echo "Файл ще порожній";
}
?>
<p><a href="index.html">Назад</a></p>
