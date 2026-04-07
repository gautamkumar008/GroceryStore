<?php
session_start();
include "../config/db.php";

/* LOGIN CHECK */
checkUser();


/* CART CHECK */
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];
$total = 0;
$items = [];

/* FETCH CART ITEMS */
$ids = implode(",", array_keys($cart));
$sql = "SELECT * FROM groceries WHERE id IN ($ids)";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $qty = $cart[$row['id']];
    $row['qty'] = $qty;
    $row['subtotal'] = $qty * $row['price'];
    $total += $row['subtotal'];
    $items[] = $row;
}

/* PLACE ORDER */
if (isset($_POST['place_order'])) {
    $address = trim($_POST['address']);

    if ($address == "") {
        $error = "Address is required!";
    } else {

        /* INSERT ORDER */
        $stmt = $conn->prepare(
            "INSERT INTO orders (user_id, total_price, address) VALUES (?,?,?)"
        );
        $stmt->bind_param("ids", $user_id, $total, $address);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        /* INSERT ORDER ITEMS */
        $itemStmt = $conn->prepare(
            "INSERT INTO order_items (order_id, grocery_id, quantity, price)
             VALUES (?,?,?,?)"
        );

        foreach ($items as $item) {
            $itemStmt->bind_param(
                "iiid",
                $order_id,
                $item['id'],
                $item['qty'],
                $item['price']
            );
            $itemStmt->execute();
        }

        /* CLEAR CART */
        unset($_SESSION['cart']);

        header("Location: orders.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout | FreshBox</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.checkout-card{
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">FreshBox</a>
  </div>
</nav>

<div class="container py-4">
<div class="row">

<!-- ADDRESS -->
<div class="col-md-6">
    <div class="card checkout-card p-4">
        <h5>Delivery Address</h5>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <textarea name="address" class="form-control mb-3"
                      rows="4" placeholder="House No, Street, City, Pincode" required></textarea>

            <button name="place_order" class="btn btn-success w-100">
                Place Order
            </button>
        </form>
    </div>
</div>

<!-- ORDER SUMMARY -->
<div class="col-md-6">
    <div class="card checkout-card p-4">
        <h5>Order Summary</h5>
        <ul class="list-group mb-3">
            <?php foreach($items as $item): ?>
            <li class="list-group-item d-flex justify-content-between">
                <?= htmlspecialchars($item['name']) ?> × <?= $item['qty'] ?>
                <span>₹<?= number_format($item['subtotal'],2) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>

        <h5>Total: ₹<?= number_format($total,2) ?></h5>
    </div>
</div>

</div>
</div>

</body>
</html>
