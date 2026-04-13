<?php
session_start();
include("config/db.php");

$role = $_GET['role'];

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0){
        $_SESSION['email']=$email;
        $_SESSION['role']=$role;

        header("Location: $role/dashboard.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            height:100vh;
            background: linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Segoe UI';
        }

        .login-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius:20px;
            padding:30px;
            width:350px;
            color:white;
        }

        input {
            margin-bottom:10px;
        }
    </style>
</head>

<body>

<div class="login-card">
    <h3 class="text-center mb-3">
        <i class="fa fa-user"></i> <?php echo strtoupper($role); ?> LOGIN
    </h3>

    <form method="POST">
        <input type="email" name="email" class="form-control" placeholder="Enter Email" required>

        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>

        <button name="login" class="btn btn-light w-100 mt-2">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </form>
</div>

</body>
</html>