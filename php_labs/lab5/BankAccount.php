<?php
require_once "AccountInterface.php";

class BankAccount implements AccountInterface
{
    const MIN_BALANCE = 0;

    protected $balance;
    protected $currency;

    public function __construct($balance = 0, $currency = "USD")
    {
        if (!is_numeric($balance) || $balance < self::MIN_BALANCE) {
            throw new Exception("Некоректний початковий баланс");
        }
        $this->balance = $balance;
        $this->currency = $currency;
    }

    public function deposit($amount)
    {
        $this->checkAmount($amount);
        $this->balance += $amount;
    }

    public function withdraw($amount)
    {
        $this->checkAmount($amount);
        if ($this->balance - $amount < self::MIN_BALANCE) {
            throw new Exception("Недостатньо коштів");
        }
        $this->balance -= $amount;
    }

    public function getBalance()
    {
        return $this->balance . " " . $this->currency;
    }
    private function checkAmount($amount)
    {
        if (!is_numeric($amount) || $amount <= 0) {
            throw new Exception("Сума повинна бути додатним числом");
        }
    }
}
