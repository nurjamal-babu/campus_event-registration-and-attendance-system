
<?php
include 'config/db.php';
session_start();

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {

        $message = "Password must be at least 6 characters!";
        $message_type = "error";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, 'student')"
        );

        mysqli_stmt_bind_param(
            $stmt, "sss",
            $name, $email, $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Registration Successful! Please Login.";
            $message_type = "success";

        } else {

            $message = "Email already exists or registration failed!";
            $message_type = "error";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Registration | Campus Event</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <script src="assets/js/app.js" defer></script>

    <style>

        .register-icon {
            width: 65px;
            height: 65px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .register-message {
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.5;
        }

        .register-message.success {
            background: #dcfce7;
            color: #166534;
        }

        .register-message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .register-card {
            max-width: 460px;
        }

        .register-footer {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
            font-size: 13px;
        }

        .register-footer a {
            color: #4f46e5;
            font-weight: 700;
        }

        .register-card .btn {
            padding: 14px;
            font-size: 15px;
        }

    </style>

</head>

<body class="auth-page">

<div class="auth-card register-card">

    <div style="text-align:center;">

        <div class="register-icon">
            ✦
        </div>

        <h1>Create Account</h1>

        <p class="muted">
            Join your campus community and explore exciting events.
        </p>

    </div>

    <?php if (!empty($message)) { ?>

        <div class="register-message <?php echo $message_type; ?>">

            <?php echo htmlspecialchars($message); ?>

            <?php if ($message_type == "success") { ?>

                <br><br>

                <a href="login.php"
                   style="color:#166534;font-weight:bold;">
                    Login to your account →
                </a>

            <?php } ?>

        </div>

    <?php } ?>

    <form method="POST">

        <div class="form-group">

            <label>Full Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Enter your full name"
                required
            >

        </div>

        <div class="form-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email address"
                required
            >

        </div>

        <div class="form-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Minimum 6 characters"
                minlength="6"
                required
            >

        </div>

        <button type="submit" class="btn"
                style="width:100%;">

            Create Account →

        </button>

    </form>

    <div class="register-footer">

        Already have an account?

        <a href="login.php">Login Now</a>

        <br><br>

        <a href="index.php"
           style="color:#64748b;font-weight:500;">

            ← Back to Home

        </a>

    </div>

</div>

</body>
</html>
