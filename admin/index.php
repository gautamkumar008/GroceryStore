<?php
include "../config/db.php";
checkAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | FreshBox</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: "Segoe UI", system-ui, sans-serif;
}

/* Navbar */
.navbar {
    background: #2e7d32;
}
.navbar-brand {
    font-weight: 700;
    letter-spacing: 0.5px;
}

/* Dashboard cards */
.dashboard-card {
    border: none;
    border-radius: 16px;
    padding: 1.5rem;
    height: 100%;
    transition: all 0.35s ease;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
.dashboard-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #fff;
}
.bg-grocery { background: linear-gradient(135deg,#4caf50,#2e7d32); }
.bg-users   { background: linear-gradient(135deg,#42a5f5,#1565c0); }
.bg-orders  { background: linear-gradient(135deg,#ff9800,#ef6c00); }
.bg-logout  { background: linear-gradient(135deg,#ef5350,#c62828); }

.card-title {
    font-weight: 600;
    margin-bottom: .3rem;
}
.card-text {
    font-size: 0.9rem;
    color: #6c757d;
}

/* Page heading */
.page-title {
    font-weight: 700;
    color: #2e7d32;
}
.welcome-text {
    color: #6c757d;
    font-size: 0.95rem;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            🥬 FreshBox Admin
        </a>
        <div class="ms-auto text-white small">
            Logged in as <strong><?php echo $_SESSION['admin_name']; ?></strong>
        </div>
    </div>
</nav>

<!-- Main -->
<div class="container py-5">

    <div class="mb-4">
        <h3 class="page-title">Dashboard</h3>
        <p class="welcome-text">Manage groceries, users, and orders from one place.</p>
    </div>

    <div class="row g-4">

        <!-- Groceries -->
        <div class="col-xl-3 col-md-6">
            <a href="view_groceries.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon bg-grocery">
                        <i class="bi bi-basket"></i>
                    </div>
                    <h5 class="card-title">Groceries</h5>
                    <p class="card-text">Add, update, and manage grocery items</p>
                </div>
            </a>
        </div>

        <!-- Users -->
        <div class="col-xl-3 col-md-6">
            <a href="users.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon bg-users">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="card-title">Users</h5>
                    <p class="card-text">View and remove registered users</p>
                </div>
            </a>
        </div>

        <!-- Orders -->
        <div class="col-xl-3 col-md-6">
            <a href="orders.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon bg-orders">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h5 class="card-title">Orders</h5>
                    <p class="card-text">Accept, cancel, and track orders</p>
                </div>
            </a>
        </div>

        <!-- Logout -->
        <div class="col-xl-3 col-md-6">
            <a href="logout.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon bg-logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </div>
                    <h5 class="card-title">Logout</h5>
                    <p class="card-text">Sign out from admin panel</p>
                </div>
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
