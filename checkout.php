<?php 
session_start();
include("connect.php");
include('includes/header.php');
include('includes/navbar.php');

$grand_total = 0;
$items = [];

if (isset($_POST['checkout_ids']) && is_array($_POST['checkout_ids']) && count($_POST['checkout_ids']) > 0) {
    $checkout_ids = array_map('trim', $_POST['checkout_ids']);

    $placeholders = implode(',', array_fill(0, count($checkout_ids), '?'));
    $types = str_repeat('s', count($checkout_ids));

    $sql = "SELECT productID, productname, price, quantity, total FROM tbl_cart WHERE productID IN ($placeholders)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param($types, ...$checkout_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $grand_total += $row['total'];
    }

    $voucher = '';
    $discount_amount = 0;

    if (!empty($_POST['voucher'])) {
        $voucher = strtoupper(trim($_POST['voucher']));
        switch ($voucher) {
            case 'DISCOUNT10': $discount_amount = $grand_total * 0.10; break;
            case 'LESS100':    $discount_amount = 100; break;
            case 'FREESHIP':   $discount_amount = 50; break;
            case 'HALFOFF':    $discount_amount = $grand_total * 0.50; break;
            case 'WELCOME25':  $discount_amount = $grand_total * 0.25; break;
            default: $voucher = ''; $discount_amount = 0; break;
        }

        $grand_total -= $discount_amount;
        if ($grand_total < 0) $grand_total = 0;
    }

} else {
    $_SESSION['checkout_error'] = "Please select at least one item to checkout.";
    header("Location: load-product.php");
    exit();
}
?>

<div class="container mt-5">
    <h3 class="text-light mb-4">🧾 Order Summary</h3>
    <div class="table-responsive">
        <table class="table table-dark table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['productID']) ?></td>
                    <td><?= htmlspecialchars($item['productname']) ?></td>
                    <td>₱<?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₱<?= number_format($item['total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>

                <tr id="voucher-row" style="display:none;">
                    <td colspan="4" class="text-end text-success"><strong>Voucher (<span id="voucher-name"></span>) Applied:</strong></td>
                    <td class="text-success">− ₱<span id="discount-amount">0.00</span></td>
                </tr>

                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                    <td><strong>₱<span id="grand-total"><?= number_format($grand_total, 2) ?></span></strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <form action="action.php" method="POST" class="bg-secondary p-4 rounded shadow-sm mt-4 needs-validation" novalidate>
        <h5 class="text-light mb-3">💳 Customer Info & Payment</h5>

        <div class="mb-3">
            <label for="name" class="form-label text-light">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
            <div class="invalid-feedback">Please enter your name.</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label text-light">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
            <div class="invalid-feedback">Please enter a valid email.</div>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label text-light">Mobile Number</label>
            <input type="tel" name="phone" id="phone" class="form-control" pattern="^(09|\+639)\d{9}$" required>
            <div class="invalid-feedback">Please enter a valid phone number.</div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label text-light">Shipping Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
            <div class="invalid-feedback">Please enter your shipping address.</div>
        </div>

        <div class="mb-3">
            <label for="voucher" class="form-label text-light">🎟️ Voucher Code (Optional)</label>
            <input type="text" name="voucher" id="voucher" class="form-control" placeholder="e.g. LESS100" value="<?= htmlspecialchars($voucher) ?>">
        </div>

        <div class="mb-4">
            <label for="mop" class="form-label text-light fw-bold">Select Payment Method</label>
            <select class="form-select" id="mop" name="mop" required>
                <option value="" disabled selected>Choose a payment method</option>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Gcash">Gcash</option>
                <option value="PayPal">PayPal</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
            <div class="invalid-feedback">Please select a payment method.</div>
        </div>

        <!-- Hidden Fields -->
        <input type="hidden" name="products" value="<?= implode(', ', array_column($items, 'productname')) ?>">
        <input type="hidden" name="grand_total" id="grand_total_input" value="<?= $grand_total ?>">
        <input type="hidden" name="action" value="order">

        <div class="form-group d-grid mb-3">
            <input type="submit" value="Place Order" class="btn btn-danger btn-block">
        </div>
    </form>
</div>

<?php include('includes/scripts.php'); ?>

<script>
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()

function applyVoucherRealtime() {
    const voucherInput = document.getElementById('voucher').value.trim().toUpperCase();
    const originalTotal = <?= $grand_total + $discount_amount ?>;
    let discount = 0;

    switch (voucherInput) {
        case 'DISCOUNT10':
            discount = originalTotal * 0.10;
            break;
        case 'LESS100':
            discount = 100;
            break;
        case 'FREESHIP':
            discount = 50;
            break;
        case 'HALFOFF':
            discount = originalTotal * 0.50;
            break;
        case 'WELCOME25':
            discount = originalTotal * 0.25;
            break;
        default:
            discount = 0;
    }

    let newTotal = originalTotal - discount;
    if (newTotal < 0) newTotal = 0;

    const voucherRow = document.getElementById('voucher-row');
    if (discount > 0) {
        voucherRow.style.display = 'table-row';
        document.getElementById('voucher-name').innerText = voucherInput;
        document.getElementById('discount-amount').innerText = discount.toFixed(2);
    } else {
        voucherRow.style.display = 'none';
    }

    document.getElementById('grand-total').innerText = newTotal.toFixed(2);
    document.getElementById('grand_total_input').value = newTotal.toFixed(2);
}

document.getElementById('voucher').addEventListener('input', applyVoucherRealtime);
</script>

</body>
</html>
