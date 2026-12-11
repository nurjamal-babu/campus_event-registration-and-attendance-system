
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST['event_id'])) {

    $event_id = (int) $_POST['event_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM events WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

header("Location: manage_events.php");
exit();
?>
