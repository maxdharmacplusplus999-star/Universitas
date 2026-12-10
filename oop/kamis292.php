<?php
class BankAccount
{
    private $balance = 0;

    public function deposit($amount)
    {
        //$this->balance = $this->balance + $amount;
        $this->balance += $amount;
    }

    public function getBalance()
    {
        return $this->balance;
    }
}

$account = new BankAccount();
$account->deposit(10000);
$account->deposit(15000);
echo "Saldo: " . $account->getBalance();
// echo $account->balance;
// $account->balance = 25000;