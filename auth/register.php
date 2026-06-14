<?php

require '../includes/config.php';

$message = "";

if(isset($_POST['register'])){

$fullname = trim($_POST['fullname']);
$phone = trim($_POST['phone']);
$email = trim($_POST['email']);
$gender = trim($_POST['gender']);
$age = (int)$_POST['age'];
$field_of_study = trim($_POST['field_of_study']);
$university_name = trim($_POST['university_name']);
$present_address = trim($_POST['present_address']);
$permanent_address = trim($_POST['permanent_address']);
$password = $_POST['password'];
if($age < 13 || $age > 120){

    $message =
    "Please enter a valid age.";

}
    if(strlen($password) < 6){
        $message = "Password must be at least 6 characters.";
    }
    else{

        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email=?"
        );

        $check->execute([$email]);

        if($check->rowCount() > 0){

            $message = "Email already exists.";

        }else{

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
$captcha = $_POST['g-recaptcha-response'];

$secretKey = "6Ld6Dx4tAAAAAHohdbQ-kJbfn5QSxlfKfg8J4b2g";

$verify = file_get_contents(
"https://www.google.com/recaptcha/api/siteverify?secret="
.$secretKey.
"&response=".$captcha
);

$response = json_decode($verify);

if(!$response->success){

    $message =
    "Please complete the CAPTCHA.";

}
            $stmt = $pdo->prepare(
"
INSERT INTO users
(
fullname,
phone,
email,
password,
gender,
age,
field_of_study,
university_name,
present_address,
permanent_address
)
VALUES
(?,?,?,?,?,?,?,?,?,?)
"
);

$stmt->execute([
$fullname,
$phone,
$email,
$hashedPassword,
$gender,
$age,
$field_of_study,
$university_name,
$present_address,
$permanent_address
]);

            header("Location: login.php?success=1");
            exit();
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet"
          href="../assets/css/auth.css">
</head>
<body>

<div class="container">

<form class="card" method="POST">

<h2>Create Account</h2>

<?php if($message): ?>
<div class="message">
<?= $message ?>
</div>
<?php endif; ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<div class="form-grid">

    <div class="input-group">
        <input type="text"
               name="fullname"
               placeholder="Full Name"
               required>
    </div>

    <div class="input-group">
        <input type="text"
               name="phone"
               placeholder="Phone Number"
               required>
    </div>

    <div class="input-group">
        <input type="email"
               name="email"
               placeholder="Email Address"
               required>
    </div>

    <div class="input-group">
        <input type="number"
               name="age"
               placeholder="Age"
               min="13"
               max="120"
               required>
    </div>

    <div class="input-group">
        <select name="gender" required>
            <option value="" disabled selected>
                Select Gender
            </option>

            <option value="Male">Male</option>

            <option value="Female">Female</option>

            <option value="Non-Binary">
                Non-Binary
            </option>

            <option value="Prefer Not To Say">
                Prefer Not To Say
            </option>
        </select>
    </div>

    <div class="input-group">
        <input type="text"
               name="field_of_study"
               placeholder="Field of Study"
               required>
    </div>

    <div class="input-group full-width">
        <input type="text"
               name="university_name"
               placeholder="University Name"
               required>
    </div>

    <div class="input-group full-width">
        <textarea
        name="present_address"
        placeholder="Present Address"
        required></textarea>
    </div>

    <div class="input-group full-width">
        <textarea
        name="permanent_address"
        placeholder="Permanent Address"
        required></textarea>
    </div>

    <div class="input-group">
        <input type="password"
               name="password"
               placeholder="Password"
               required>
    </div>

    <div class="input-group">
        <input type="password"
               name="confirm_password"
               placeholder="Confirm Password"
               required>
    </div>

</div>
<div
class="g-recaptcha"
data-sitekey="6Ld6Dx4tAAAAAAXbRmpi7nLYtelTb4qAPWhhWj-C">
</div>
<button
class="btn"
type="submit"
name="register">
Register
</button>

<p style="color:white">
Already have an account?
<a href="login.php">Login</a>
</p>

</form>

</div>

</body>
</html>