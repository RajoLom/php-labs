<?php
require "../timeout.php";
header("Content-Type: text/html; charset=UTF-8");

$products = ["Хліб", "Молоко", "Яблука", "Шоколад"];

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
    $_SESSION["previous"] = isset($_COOKIE["history"]) ? json_decode($_COOKIE["history"], true) : [];
}

if (isset($_POST["product"]) && in_array($_POST["product"], $products)) {
    $_SESSION["cart"][] = $_POST["product"];

    $all = array_merge($_SESSION["previous"] ?? [], $_SESSION["cart"]);
    $all = array_values(array_unique($all));
    setcookie("history", json_encode($all), time() + 30 * 24 * 60 * 60);

    header("Location: index.php");
    exit;
}

if (isset($_POST["end"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<meta charset="UTF-8">
<h2>Товари</h2>
<?php foreach ($products as $p): ?>
    <form method="POST">
        <?= $p ?>
        <button type="submit" name="product" value="<?= $p ?>">Додати</button>
    </form>
<?php endforeach; ?>

<h2>Корзина</h2>
<?php foreach ($_SESSION["cart"] as $item): ?>
    <p><?= htmlspecialchars($item) ?></p>
<?php endforeach; ?>

<h2>Попередні покупки</h2>
<?php foreach ($_SESSION["previous"] ?? [] as $item): ?>
    <p><?= htmlspecialchars($item) ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="submit" name="end" value="Завершити сеанс">
</form>
