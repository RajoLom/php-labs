<?php
header("Content-Type: text/html; charset=UTF-8");

if (!empty($_POST["username"])) {
    setcookie("username", $_POST["username"], time() + 7 * 24 * 60 * 60);
    header("Location: index.php");
    exit;
}

if (isset($_POST["delete"])) {
    setcookie("username", "", time() - 3600);
    header("Location: index.php");
    exit;
}
?>
<meta charset="UTF-8">
<?php if (isset($_COOKIE["username"])): ?>
    <h2>Привіт, <?= htmlspecialchars($_COOKIE["username"]) ?>!</h2>
    <form method="POST">
        <input type="submit" name="delete" value="Видалити cookie">
    </form>
<?php else: ?>
    <form method="POST">
        Ваше ім'я: <input type="text" name="username" required>
        <input type="submit" value="Зберегти">
    </form>
<?php endif; ?>
