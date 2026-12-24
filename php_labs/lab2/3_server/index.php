<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.php");
    exit;
}
header("Content-Type: text/html; charset=UTF-8");
?>
<meta charset="UTF-8">
<h2>Інформація про сервер і запит</h2>
<p>IP-адреса клієнта: <?= $_SERVER["REMOTE_ADDR"] ?></p>
<p>Браузер: <?= htmlspecialchars($_SERVER["HTTP_USER_AGENT"] ?? "невідомо") ?></p>
<p>Назва скрипта: <?= htmlspecialchars($_SERVER["PHP_SELF"]) ?></p>
<p>Метод запиту: <?= $_SERVER["REQUEST_METHOD"] ?></p>
<p>Шлях до файлу: <?= $_SERVER["SCRIPT_FILENAME"] ?></p>
<a href="form.php">Назад</a>
