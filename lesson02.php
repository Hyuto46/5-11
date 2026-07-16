<?php

class Account
{
    private string $accountNumber;
    private int $balance;
    private string $type;

    public function __construct(string $accountNumber, string $type)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = 0;
        $this->type = $type;
    }

    public function deposit(int $amount): void
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw(int $amount): void
    {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "残高不足、または金額が正しくありません。" . PHP_EOL;
        }
    }

    public function getBalance(): int
    {
        return $this->balance;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getType(): string
    {
        return $this->type;
    }
}

class Customer
{
    private string $name;
    private Account $account;

    public function __construct(string $name, Account $account)
    {
        $this->name = $name;
        $this->account = $account;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAccountDetails(): string
    {
        return "顧客名：" . $this->name . PHP_EOL
            . "口座番号：" . $this->account->getAccountNumber() . PHP_EOL
            . "口座種類：" . $this->account->getType() . PHP_EOL
            . "残高：" . $this->account->getBalance() . "円" . PHP_EOL;
    }
}

class Bank
{
    private array $customers = [];

    public function addCustomer(Customer $customer): void
    {
        $this->customers[] = $customer;
    }

    public function getCustomerInfo(string $name): string
    {
        foreach ($this->customers as $customer) {
            if ($customer->getName() === $name) {
                return $customer->getAccountDetails();
            }
        }

        return $name . "さんは登録されていません。" . PHP_EOL;
    }
}

$account = new Account("1234567", "普通預金");

$account->deposit(1000000000000);
$account->withdraw(3000);

$customer = new Customer("畑井", $account);

$bank = new Bank();
$bank->addCustomer($customer);

echo $bank->getCustomerInfo("畑井");
