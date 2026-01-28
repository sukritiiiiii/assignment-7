<?php
class BankAccount {
    private $accountNumber;
    private $accountHolder;
    private $balance;
    private $pin;
    private $transactions = [];

    public function __construct($accountNumber, $accountHolder, $balance, $pin) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
        $this->pin = $pin;
        $this->transactions[] = "Account created with balance Rs. $balance";
    }

    public function deposit($amount) {
        $this->balance += $amount;
        $this->transactions[] = "Deposited Rs. $amount";
    }

    public function withdraw($amount, $pin) {
        if ($this->pin !== $pin) {
            return "Invalid PIN";
        }
        if ($amount > $this->balance) {
            return "Insufficient balance";
        }
        $this->balance -= $amount;
        $this->transactions[] = "Withdrawn Rs. $amount";
    }

    public function getBalance($pin) {
        if ($this->pin === $pin) {
            return $this->balance;
        }
        return "Invalid PIN";
    }

    public function changePin($oldPin, $newPin) {
        if ($this->pin === $oldPin) {
            $this->pin = $newPin;
            $this->transactions[] = "PIN changed successfully";
        }
    }

    public function getTransactionHistory() {
        return $this->transactions;
    }
}

/* ----- Transactions ----- */
$account = new BankAccount("ACC101", "Kabita Shrestha", 5000, 1234);
$account->deposit(2000);
$account->withdraw(1500, 1234);
$account->withdraw(500, 1234);
$account->changePin(1234, 5678);

/* Display History */
echo "<h3>Transaction History</h3>";
foreach ($account->getTransactionHistory() as $transaction) {
    echo $transaction . "<br>";
}