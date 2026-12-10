<?php
abstract class Payment
{
    abstract public function pay(float $amount): void;
}

class VisaPayment extends Payment
{
    public function pay(float $amount): void
    {
        echo "Thanh toán " . number_format($amount) . " VNĐ bằng thẻ Visa";
    }
}

class MomoPayment extends Payment
{
    public function pay(float $amount): void
    {
        echo "Thanh toán " . number_format($amount) . " VNĐ bằng ví Momo";
    }
}

class PaypalPayment extends Payment
{
    public function pay(float $amount): void
    {
        echo "Thanh toán " . number_format($amount) . " VNĐ bằng ví Paypal";
    }
}
?>