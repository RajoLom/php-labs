<?php
session_start();
header("Content-Type: text/html; charset=UTF-8");

$start = microtime(true);

if (isset($_GET["clear"])) {
    unset($_SESSION["rates"]);
}

if (!isset($_SESSION["rates"])) {

    $_SESSION["rates"] = [
        "USD" => rand(4000, 4500) / 100,
        "EUR" => rand(4500, 5000) / 100,
        "PLN" => rand(1000, 1200) / 100
    ];
    $message = "Дані сформовано заново";
} else {
    $message = "Дані взято з кешу сесії";
}
?>
<meta charset="UTF-8">
<h2>Курси валют</h2>
<?php foreach ($_SESSION["rates"] as $currency => $rate): ?>
    <p><?= $currency ?>: <?= $rate ?> грн</p>
<?php endforeach; ?>
<p><b><?= $message ?>. Час: <?= round(microtime(true) - $start, 3) ?> с</b></p>
<a href="session-cache.php?clear=1">Очистити кеш</a> |
<a href="index.html">Назад</a>
