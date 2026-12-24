<?php
session_start();
require "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($id, $hash);

    if ($stmt->fetch() && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $id;
        $_SESSION["username"] = $username;
        header("Location: Welcome.php");
        exit;
    }
    $message = "Неправильне ім'я або пароль";
}
?>
<meta charset="UTF-8">
<h2>Вхід</h2>
<p><?= $message ?></p>
<form method="POST">
    Ім'я користувача: <input type="text" name="username" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    <input type="submit" value="Увійти">
</form>
<a href="register.php">Реєстрація</a>
