<?php
require "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $email == "" || $password == "") {
        $message = "Заповніть всі поля";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Неправильний email";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Такий користувач або email вже існує";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hash);
            $stmt->execute();
            $message = "Реєстрація успішна! <a href='login.php'>Увійти</a>";
        }
    }
}
?>
<meta charset="UTF-8">
<h2>Реєстрація</h2>
<p><?= $message ?></p>
<form method="POST">
    Ім'я користувача: <input type="text" name="username" maxlength="50" required><br><br>
    Email: <input type="email" name="email" maxlength="100" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    <input type="submit" value="Зареєструватися">
</form>
<a href="index.php">На головну</a>
