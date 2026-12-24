<?php
header("Content-Type: text/html; charset=UTF-8");
require_once "BankAccount.php";
require_once "SavingsAccount.php";

echo "<meta charset='UTF-8'>";

echo "<h3>Звичайний рахунок</h3>";
$account = new BankAccount(100, "USD");
echo "Баланс: " . $account->getBalance() . "<br>";

$account->deposit(50);
echo "Після поповнення на 50: " . $account->getBalance() . "<br>";

$account->withdraw(30);
echo "Після зняття 30: " . $account->getBalance() . "<br>";

echo "<h3>Накопичувальний рахунок</h3>";
$savings = new SavingsAccount(1000, "UAH");
$savings->applyInterest();
echo "Після нарахування " . SavingsAccount::$interestRate . "%: " . $savings->getBalance() . "<br>";

SavingsAccount::$interestRate = 10;
$savings->applyInterest();
echo "Після нарахування " . SavingsAccount::$interestRate . "%: " . $savings->getBalance() . "<br>";

echo "<h3>Помилки</h3>";

try {
    $account->withdraw(1000);
} catch (Exception $e) {
    echo "Помилка: " . $e->getMessage() . "<br>";
}

try {
    $account->deposit(-20);
} catch (Exception $e) {
    echo "Помилка: " . $e->getMessage() . "<br>";
}

try {
    $savings->withdraw("abc");
} catch (Exception $e) {
    echo "Помилка: " . $e->getMessage() . "<br>";
}
