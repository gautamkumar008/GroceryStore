<?php 
    //including all session and db connection
    include "../config/db.php";

    $msg = "";
    $success = false;

    //loging 
    if(isset($_POST['login'])){
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        //found admin
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $admin = $result->fetch_assoc();
            if(password_verify($password,$admin['password'])){
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $success = true;
            } else {
                $msg = "invalid password";
            }
        } else {
            $msg = "invalid email";
        }

    }

    /*
    Note :-
        prepare() → create a safe query template
        bind_param() → insert user data safely
        execute() → run the query
        get_result() → fetch the rows returned
    */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | FreshBox</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(120deg,#4CAF50,#81C784);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }
        .login-card .btn-primary, .login-card .btn-success {
            width: 100%;
            padding: 0.7rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .login-card .btn-success:hover {
            background-color: #388E3C;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(76,175,80,0.25);
            border-color: #4CAF50;
        }
        @media (max-width: 576px){
            .login-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h3 class="text-center mb-4 text-success">FreshBox Admin</h3>

        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="admin@example.com" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn btn-success">Login</button>
        </form>

        <p class="mt-3 text-center"><small>&copy; <?php echo date('Y'); ?> FreshBox</small></p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php if($msg != ""): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo $msg; ?>',
            showConfirmButton: true
        });
    </script>
    <?php endif; ?>

    <?php if($success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Login Successful!',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
    <?php endif; ?>

</body>
</html>