
<?php
include 'config/db.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT id, name, email, password, role
         FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Account not found!";
    }

    mysqli_stmt_close($stmt);
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login | Campus Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>

<body class="auth-page">

<div class="auth-card">

    <div style="text-align:center; margin-bottom:25px;">

        <div style="font-size:40px; color:#4f46e5;">◆</div>

        <h1>Welcome Back!</h1>

        <p class="muted">
            Login to your Campus Event account
        </p>

    </div>

    <?php if(isset($error)) { ?>
        <div class="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <!-- <label>Email Address</label> -->

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                required
            >
        </div>

        <div class="form-group">
            <!-- <label>Password</label> -->

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" name="login" class="btn"
            style="width:100%; margin-top:10px;">
            Login to Account →
        </button>

    </form>

    <p style="text-align:center; margin-top:25px;">
        Don't have an account?
        <a href="register.php" style="color:#4f46e5; font-weight:700;">
            Register Now
        </a>
    </p>

    <p style="text-align:center; margin-top:15px;">
        <a href="index.php" style="color:#64748b;">
            ← Back to Home
        </a>
    </p>

</div>

</body>
</html>
