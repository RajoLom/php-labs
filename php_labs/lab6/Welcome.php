<?php
session_start();
header("Content-Type: text/html; charset=UTF-8");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<meta charset="UTF-8">
<h2>Вітаємо, <?= htmlspecialchars($_SESSION["username"]) ?>!</h2>
<p>Це захищена сторінка.</p>
<a href="logout.php">Вийти</a>
