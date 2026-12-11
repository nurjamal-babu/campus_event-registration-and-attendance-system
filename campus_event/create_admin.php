
<?php
include 'config/db.php';

$name = "Administrator";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$stmt = mysqli_prepare($conn,
    "SELECT id FROM users WHERE email = ?"
);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    $stmt = mysqli_prepare($conn,
        "UPDATE users SET password = ?, role = 'admin'
         WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $password, $email);
    mysqli_stmt_execute($stmt);

    echo "Admin Password Updated Successfully!";

} else {

    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (name, email, password, role)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "ssss",
        $name, $email, $password, $role
    );

    mysqli_stmt_execute($stmt);

    echo "Admin Created Successfully!";
}
?>
