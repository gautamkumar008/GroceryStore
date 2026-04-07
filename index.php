<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FreshBox | Online Grocery Store</title>

<!-- Bootstrap -->
 <!-- gautam@gmail.com 
  admin123-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
html {
    scroll-behavior: smooth;
}

:root {
    --green: #2e7d32;
    --light-green: #66bb6a;
}

/* Body */
body {
    background: #f8f9fa;
    padding-top: 80px; /* FIX navbar overlap */
}

/* Scroll Progress */
#scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    height: 4px;
    width: 0%;
    background: linear-gradient(to right, #66bb6a, #2e7d32);
    z-index: 9998;
}

/* Navbar */
.navbar {
    z-index: 10000; /* FIX CLICK ISSUE */
}

.navbar-brand {
    font-weight: 800;
    font-size: 1.4rem;
    color: var(--green) !important;
}

/* Fix anchor offset */
section {
    scroll-margin-top: 100px;
}

/* Hero */
.hero {
    background: linear-gradient(120deg, var(--green), var(--light-green));
    color: white;
}

.hero-badge {
    background: rgba(255,255,255,0.2);
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.9rem;
}

/* Titles */
.section-title {
    color: var(--green);
    font-weight: 800;
}

/* Cards */
.feature-card {
    border-radius: 18px;
    transition: 0.3s;
    border: none;
    background: #fff;
}

.feature-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* Admin Button */
.admin-btn {
    background: #212529;
    color: white;
}

.admin-btn:hover {
    background: #000;
}

/* Stats */
.stat-box h2 {
    color: var(--green);
    font-weight: 800;
}

/* Footer */
footer {
    background: #fff;
}
</style>
</head>

<body>

<!-- Scroll Progress -->
<div id="scroll-progress"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">FreshBox</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#why">Why Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#how">How It Works</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>

      <div class="ms-lg-3 mt-2 mt-lg-0">
        <a href="user/login.php" class="btn btn-success btn-sm me-2">Login</a>
        <a href="user/signup.php" class="btn btn-outline-success btn-sm me-2">Signup</a>
        <a href="admin/login.php" class="btn admin-btn btn-sm">Admin</a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero text-center py-5">
  <div class="container">
    <span class="hero-badge mb-3 d-inline-block">🌱 100% Fresh & Trusted</span>
    <h1 class="fw-bold mt-3 display-5">Fresh Groceries,<br>Delivered Smarter & Faster</h1>
    <p class="lead mt-3">
      Shop fresh vegetables, fruits, daily essentials, and groceries
      with doorstep delivery at unbeatable prices.
    </p>

    <div class="mt-4">
      <a href="user/signup.php" class="btn btn-light btn-lg me-2">Start Shopping</a>
      <a href="user/login.php" class="btn btn-outline-light btn-lg">Login</a>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="container py-5" id="stats">
  <div class="row text-center g-4">
    <div class="col-md-3 stat-box">
      <h2 class="counter" data-target="100000" data-suffix="+">0</h2>
      <p>Happy Customers</p>
    </div>
    <div class="col-md-3 stat-box">
      <h2 class="counter" data-target="500" data-suffix="+">0</h2>
      <p>Daily Orders</p>
    </div>
    <div class="col-md-3 stat-box">
      <h2 class="counter" data-target="100" data-suffix="%">0%</h2>
      <p>Fresh Products</p>
    </div>
    <div class="col-md-3 stat-box">
      <h2 class="counter" data-target="24" data-suffix="/7">0</h2>
      <p>Support</p>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="container py-5" id="about">
  <h2 class="text-center section-title mb-4">About FreshBox</h2>
  <p class="text-center w-75 mx-auto">
    FreshBox is a next-generation online grocery platform built to simplify
    your daily shopping with quality, hygiene, and fast delivery.
  </p>
</section>

<!-- WHY US -->
<section class="container py-5" id="why">
  <h2 class="text-center section-title mb-4">Why Choose FreshBox?</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card feature-card p-4 text-center">
        <h5>🥬 Premium Quality</h5>
        <p>Direct sourcing from trusted farmers.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card p-4 text-center">
        <h5>💰 Transparent Pricing</h5>
        <p>No hidden charges, best value guaranteed.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card p-4 text-center">
        <h5>🚚 Lightning Delivery</h5>
        <p>On-time delivery with live tracking.</p>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="container py-5" id="how">
  <h2 class="text-center section-title mb-4">How It Works</h2>
  <div class="row text-center">
    <div class="col-md-3"><h1 class="text-success">1</h1><p>Create Account</p></div>
    <div class="col-md-3"><h1 class="text-success">2</h1><p>Select Products</p></div>
    <div class="col-md-3"><h1 class="text-success">3</h1><p>Add to Cart</p></div>
    <div class="col-md-3"><h1 class="text-success">4</h1><p>Fast Checkout</p></div>
  </div>
</section>

<!-- CONTACT -->
<section class="container py-5" id="contact">
  <h2 class="text-center section-title mb-4">Contact Us</h2>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm">
        <p><strong>Email:</strong> support@freshbox.com</p>
        <p><strong>Phone:</strong> +91 98765 43210</p>
        <p><strong>Address:</strong> FreshBox HQ, India</p>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-3 shadow-sm">
  <small>&copy; <?php echo date('Y'); ?> FreshBox. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- COUNTER -->
<script>
const counters = document.querySelectorAll('.counter');
let started = false;

function startCounters() {
    counters.forEach(counter => {
        const target = +counter.dataset.target;
        const suffix = counter.dataset.suffix || '';
        let count = 0;
        const step = target / 120;

        function update() {
            count += step;
            if (count < target) {
                counter.innerText = Math.ceil(count) + suffix;
                requestAnimationFrame(update);
            } else {
                counter.innerText = target + suffix;
            }
        }
        update();
    });
}

window.addEventListener('scroll', () => {
    const stats = document.getElementById('stats');
    if (!started && stats.getBoundingClientRect().top < window.innerHeight) {
        startCounters();
        started = true;
    }
});
</script>

<!-- SCROLL PROGRESS -->
<script>
window.addEventListener('scroll', () => {
    const scrollTop = document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    document.getElementById('scroll-progress').style.width =
        (scrollTop / height) * 100 + '%';
});
</script>

</body>
</html>
