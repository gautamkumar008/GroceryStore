<?php
session_start();
include "../config/db.php";

/* LOGIN CHECK */
checkUser();

$user_id = $_SESSION['user_id']; 

/* CANCEL ORDER */
if (isset($_GET['cancel'])) {
    $order_id = (int)$_GET['cancel'];

    $stmt = $conn->prepare(
        "UPDATE orders SET status='Cancelled'
         WHERE id=? AND user_id=? AND status='Pending'"
    );
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();

    header("Location: orders.php");
    exit;
}

/* FETCH ORDERS */
$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE user_id=? ORDER BY id DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders | FreshBox</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.order-card{
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,.1);
}
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">FreshBox</a>
    <a class="btn btn-light btn-sm" href="cart.php">Cart</a>
  </div>
</nav>

<div class="container py-4">
<h3 class="mb-4">My Orders</h3>

<?php if($orders->num_rows == 0): ?>
    <div class="alert alert-info">No orders yet.</div>
<?php endif; ?>

<?php while($order = $orders->fetch_assoc()): ?>

<div class="card order-card mb-4">
<div class="card-body">

<div class="d-flex justify-content-between">
    <h6>Order #<?= $order['id'] ?></h6>
    <span class="badge 
        <?= $order['status']=='Pending'?'bg-warning':
            ($order['status']=='Cancelled'?'bg-danger':'bg-success') ?>">
        <?= $order['status'] ?>
    </span>
</div>

<p class="mb-1"><strong>Date:</strong> <?= $order['created_at'] ?></p>
<p class="mb-1"><strong>Address:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>

<hr>

<!-- ORDER ITEMS -->
<ul class="list-group mb-3">
<?php
$itemStmt = $conn->prepare(
    "SELECT oi.*, g.name
     FROM order_items oi
     JOIN groceries g ON g.id = oi.grocery_id
     WHERE oi.order_id=?"
);
$itemStmt->bind_param("i", $order['id']);
$itemStmt->execute();
$items = $itemStmt->get_result();

while($item = $items->fetch_assoc()):
?>
<li class="list-group-item d-flex justify-content-between">
    <?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?>
    <span>₹<?= number_format($item['price'] * $item['quantity'],2) ?></span>
</li>
<?php endwhile; ?>
</ul>

<div class="d-flex justify-content-between align-items-center">
    <strong>Total: ₹<?= number_format($order['total_price'],2) ?></strong>

    <?php if($order['status'] == 'Pending'): ?>
        <a href="?cancel=<?= $order['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Cancel this order?')">
           Cancel Order
        </a>
    <?php endif; ?>
</div>

</div>
</div>

<?php endwhile; ?>

</div>

</body>
</html>
