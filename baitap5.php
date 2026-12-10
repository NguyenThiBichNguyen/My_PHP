<?php

abstract class Payment {
    protected $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }

    abstract public function processPayment();

    public function showAmount() {
        echo "Số tiền: " . $this->amount . " VNĐ<br>";
    }
}

interface Refundable {
    public function refund();
}

class CashPayment extends Payment {
    public function processPayment() {
        echo "Thanh toán bằng tiền mặt<br>";
        $this->showAmount();
    }
}

class BankPayment extends Payment implements Refundable {
    public function processPayment() {
        echo "Thanh toán bằng chuyển khoản<br>";
        $this->showAmount();
    }

    public function refund() {
        echo "Đã hoàn tiền: " . $this->amount . " VNĐ<br>";
    }
}

$payments = [
    new CashPayment(500000),
    new BankPayment(1000000)
];

foreach ($payments as $payment) {
    $payment->processPayment();

    if ($payment instanceof Refundable) {
        $payment->refund();
    }

    echo "<hr>";
}

?>