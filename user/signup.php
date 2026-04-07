<?php
include "../config/db.php";

$msg = "";
$success = false;

if(isset($_POST['signup'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if($name == "" || $email == "" || $password == ""){
        $msg = "All fields are required";
    } else {
        // check email exists 
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows > 0){
            $msg = "Email already registered";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hash);

            if($stmt->execute()){
                $success = true;
            } else {
                $msg = "Signup failed. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up | FreshBox</title>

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
    <h4 class="text-center text-success mb-3">Create Account</h4>

    <form method="POST">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button name="signup" class="btn btn-success w-100">Sign Up</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Already have an account?
        <a href="login.php" class="text-success fw-semibold">Login</a>
    </p>
</div>

<?php if($msg != ""): ?>
<script>
Swal.fire({ icon:'error', title:'Oops', text:'<?= $msg ?>' });
</script>
<?php endif; ?>

<?php if($success): ?>
<script>
Swal.fire({
    icon:'success',
    title:'Account created!',
    text:'Please login',
    timer:1500,
    showConfirmButton:false
}).then(()=>window.location='login.php');
</script>
<?php endif; ?>

</body>
</html>
