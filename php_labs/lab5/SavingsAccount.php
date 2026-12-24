<?php
require_once "BankAccount.php";

class SavingsAccount extends BankAccount
{
    public static $interestRate = 5;

    public function applyInterest()
    {
        $this->balance += $this->balance * self::$interestRate / 100;
    }

    public function getBalance()
    {
        return "Накопичувальний рахунок: " . parent::getBalance();
    }
}
