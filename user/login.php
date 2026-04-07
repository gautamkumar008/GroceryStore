<?php
include "../config/db.php";

$msg = "";
$success = false;

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 1){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $success = true;
        } else {
            $msg = "Invalid password";
        }
    } else {
        $msg = "Account not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | FreshBox</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    background: linear-gradient(120deg,#43a047,#81c784);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card {
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,.2);
}
</style>
</head>
<body>

<div class="card p-4" style="width:100%;max-width:400px;">
    <h4 class="text-center text-success mb-3">Welcome Back</h4>

    <form method="POST">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button name="login" class="btn btn-success w-100">Login</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Don’t have an account?
        <a href="signup.php" class="text-success fw-semibold">Sign up</a>
    </p>
</div>

<?php if($msg != ""): ?>
<script>
Swal.fire({ icon:'error', title:'Login Failed', text:'<?= $msg ?>' });
</script>
<?php endif; ?>

<?php if($success): ?>
<script>
Swal.fire({
    icon:'success',
    title:'Login Successful',
    timer:1200,
    showConfirmButton:false
}).then(()=>window.location='index.php');
</script>
<?php endif; ?>

</body>
</html>
