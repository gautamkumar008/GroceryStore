<?php
include "../config/db.php";

// fetch groceries
$result = $conn->query("SELECT * FROM groceries ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FreshBox | Fresh Groceries Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
}
.navbar-brand {
    font-weight: bold;
    color: #2e7d32 !important;
}
.product-card {
    border-radius: 15px;
    transition: 0.3s;
}
.product-card:hover {
    cursor: pointer;
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.product-img {
    height: 180px;
    object-fit: cover;
    border-radius: 15px 15px 0 0;
}
.price {
    font-size: 18px;
    font-weight: bold;
    color: #2e7d32;
}
</style>
</head>

<body>

<!-- 🔹 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">FreshBox</a>

    <div class="ms-auto">
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="cart.php" class="btn btn-outline-success me-2">Cart</a>
        <a href="orders.php" class="btn btn-outline-primary me-2">My Orders</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-success me-2">Login</a>
        <a href="signup.php" class="btn btn-outline-success">Signup</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- 🔹 HERO -->
<section class="py-5 text-center bg-success text-white">
    <div class="container">
        <h1 class="fw-bold">Fresh Groceries Delivered</h1>
        <p class="mb-0">Fast • Fresh • Affordable</p>
    </div>
</section>

<!-- 🔹 PRODUCTS -->
<div class="container my-5">
    <h3 class="mb-4 text-success">Available Groceries</h3>

    <div class="row g-4">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card h-100">
                        <img src="../uploads/<?php echo $row['image'] ?: 'default.png'; ?>" class="product-img">

                        <div class="card-body">
                            <h6><?php echo htmlspecialchars($row['name']); ?></h6>
                            <p class="text-muted small"><?php echo htmlspecialchars($row['description']); ?></p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">₹<?php echo $row['price']; ?></span>
                                <small class="text-muted">Stock: <?php echo $row['stock']; ?></small>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0">
                            <?php if($row['stock'] > 0): ?>
                                <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-success w-100">
                                    Add to Cart
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">No groceries available.</p>
        <?php endif; ?>
    </div>
</div>

<!-- 🔹 FOOTER -->
<footer class="text-center py-3 bg-white shadow-sm">
    <small>&copy; <?php echo date('Y'); ?> FreshBox. All rights reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
