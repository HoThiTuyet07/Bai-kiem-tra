<?php
require_once 'Payment.php';

$amount = (float) ($_POST['amount'] ?? 0);
$method = $_POST['method'] ?? 'all';

$payments = [];
if ($method === 'visa') {
    $payments[] = new VisaPayment();
} elseif ($method === 'momo') {
    $payments[] = new MomoPayment();
} elseif ($method === 'paypal') {
    $payments[] = new PaypalPayment();
} else {
    $payments = [new VisaPayment(), new MomoPayment(), new PaypalPayment()];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-info mb-4">Kết quả giao dịch</h2>
        <div class="card p-4 shadow-sm">
            <ul class="list-group">
                <?php foreach ($payments as $payment): ?>
                    <li class="list-group-item">
                        <?php $payment->pay($amount);?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="index.php" class="btn btn-secondary mt-3">Nhập lại</a>
    </div>
</body>
</html>