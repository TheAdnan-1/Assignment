<?php

require '../includes/config.php';

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM users
         WHERE email=?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if(
        $user &&
        password_verify(
            $password,
            $user['password']
        )
    ){

        $_SESSION['user_id'] =
            $user['id'];

        $_SESSION['fullname'] =
            $user['fullname'];

        header(
            "Location: ../dashboard.php"
        );
        exit();

    }else{

        $message =
            "Invalid email or password.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet"
href="../assets/css/auth.css">

</head>
<body>

<div class="container">

<form class="card" method="POST">

<h2>Welcome Back</h2>

<?php if(isset($_GET['success'])): ?>
<div class="message">
Registration successful.
Please login.
</div>
<?php endif; ?>

<?php if($message): ?>
<div class="message">
<?= $message ?>
</div>
<?php endif; ?>
<div class="input-group">
<input
type="email"
name="email"
placeholder="Email Address"
required>
</div>
<div class="input-group">
<input
type="password"
name="password"
placeholder="Password"
required>
</div>
<button
class="btn"
type="submit"
name="login">
Login
</button>

<p style="color:white">
No account?
<a href="register.php">
Register
</a>
</p>

</form>

</div>

</body>
</html>