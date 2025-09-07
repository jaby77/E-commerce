<?php
require 'connect.php';

if (isset($_POST['action']) && $_POST['action'] == 'order') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $products = $_POST['products'];
    $grand_total = $_POST['grand_total'];
    $address = $_POST['address'];
    $mop = $_POST['mop'];

    $stmt = $con->prepare('INSERT INTO tbl_orders (name, mobile, address, mop, products, total_amount) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssd', $name, $phone, $address, $mop, $products, $grand_total);
    $stmt->execute();

    // Optional: Only clear selected items in real-world apps
    $stmt2 = $con->prepare('DELETE FROM tbl_cart');
    $stmt2->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1e1e2f;
            color: white;
            padding-top: 50px;
        }
        .confirmation-card {
            background-color: #2c2f3f;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.4);
        }
        .highlight {
            color: #ffc107;
        }
        .amount {
            font-size: 1.5rem;
            color: #0f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-card text-center animate__animated animate__fadeInUp">
            <h1 class="display-4 text-danger">🎉 Thank You!</h1>
            <h4 class="text-success mb-4">Your Order Has Been Placed Successfully</h4>

            <div class="text-start">
                <p><strong>🛍 Items Purchased:</strong> <span class="highlight"><?= htmlspecialchars($products) ?></span></p>
                <p><strong>👤 Customer Name:</strong> <?= htmlspecialchars($name) ?></p>
                <p><strong>📞 Mobile Number:</strong> <?= htmlspecialchars($phone) ?></p>
                <p><strong>📍 Shipping Address:</strong> <?= htmlspecialchars($address) ?></p>
                <p><strong>💰 Total Amount:</strong> <span class="amount">₱<?= number_format($grand_total, 2) ?></span></p>
                <p><strong>💳 Payment Method:</strong> <?= htmlspecialchars($mop) ?></p>
            </div>

            <a href="load-product.php" class="btn btn-warning mt-4">Continue Shopping</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}
?>
