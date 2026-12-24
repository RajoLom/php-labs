<?php
require "../timeout.php";
header("Content-Type: text/html; charset=UTF-8");

$error = "";

if (isset($_POST["login"], $_POST["password"])) {
    if ($_POST["login"] === "admin" && $_POST["password"] === "12345") {
        $_SESSION["user"] = $_POST["login"];
        header("Location: index.php");
        exit;
    }
    $error = "Неправильний логін або пароль";
}
?>
<meta charset="UTF-8">
<?php if (isset($_SESSION["user"])): ?>
    <h2>Вітаємо, <?= htmlspecialchars($_SESSION["user"]) ?>!</h2>
    <form action="logout.php" method="POST">
        <input type="submit" value="Вихід">
    </form>
<?php else: ?>
    <p><?= $error ?></p>
    <form method="POST">
        Логін: <input type="text" name="login" required><br><br>
        Пароль: <input type="password" name="password" required><br><br>
        <input type="submit" value="Увійти">
    </form>
    <p>(логін: admin, пароль: 12345)</p>
<?php endif; ?>
