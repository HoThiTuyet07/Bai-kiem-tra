<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-success mb-4">Thông tin thanh toán</h2>
        <div class="card p-4 shadow-lg">
            <form action="result.php" method="POST">
                <div class="mb-3">
                    <label for="amount" class="form-label">Số tiền:</label>
                    <input type="number" name="amount" id="amount" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="method" class="form-label">Phương thức thanh toán:</label>
                    <select name="method" id="method" class="form-select">
                        <option value="visa">Thẻ Visa</option>
                        <option value="momo">Ví Momo</option>
                        <option value="paypal">Ví Paypal</option>
                        <option value="all">Chạy thử cả 3 phương thức</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Thanh toán</button>
            </form>
        </div>
    </div>
</body>
</html>