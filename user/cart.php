<?php
    include "../config/db.php";
    checkUser();
    
    // Initialize cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // ADD ITEM TO CART
    if (isset($_GET['add'])) {
        $id = (int) $_GET['add'];
    
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    
        header("Location: cart.php");
        exit;
    }
    
    // REMOVE ITEM
    if (isset($_GET['remove'])) {
        $id = (int) $_GET['remove'];
        unset($_SESSION['cart'][$id]);
        header("Location: cart.php");
        exit;
    }
    
    // UPDATE QUANTITY
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = (int)$qty;
            }
        }
    }
    
    // Fetch cart items
    $items = [];
    $total = 0;
    
    if (!empty($_SESSION['cart'])) {
        $ids = implode(",", array_keys($_SESSION['cart']));
        $sql = "SELECT * FROM groceries WHERE id IN ($ids)";
        $result = $conn->query($sql);
    
        while ($row = $result->fetch_assoc()) {
            $qty = $_SESSION['cart'][$row['id']];
            $row['qty'] = $qty;
            $row['subtotal'] = $qty * $row['price'];
            $total += $row['subtotal'];
            $items[] = $row;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart | FreshBox</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f8f9fa; }
.cart-card { border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,.1); }
.cart-img { width:60px; height:60px; object-fit:cover; border-radius:8px; }
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">FreshBox</a>
  </div>
</nav>

<div class="container py-4">
    <h4 class="mb-4">Shopping Cart</h4>

    <?php if(empty($items)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php else: ?>
    <form method="POST">
        <div class="card cart-card p-3">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th width="120">Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($items as $item): ?>
                    <tr>
                        <td>
                            <img src="../uploads/<?= $item['image'] ?>" class="cart-img me-2">
                            <?= htmlspecialchars($item['name']) ?>
                        </td>
                        <td>₹<?= $item['price'] ?></td>
                        <td>
                            <input type="number" name="qty[<?= $item['id'] ?>]"
                                   value="<?= $item['qty'] ?>"
                                   class="form-control form-control-sm" min="1">
                        </td>
                        <td>₹<?= number_format($item['subtotal'],2) ?></td>
                        <td>
                            <a href="?remove=<?= $item['id'] ?>" class="btn btn-sm btn-danger">✕</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center">
                <h5>Total: ₹<?= number_format($total,2) ?></h5>
                <div>
                    <button name="update_cart" class="btn btn-outline-success btn-sm">
                        Update Cart
                    </button>
                    <a href="checkout.php" class="btn btn-success btn-sm ms-2">
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
