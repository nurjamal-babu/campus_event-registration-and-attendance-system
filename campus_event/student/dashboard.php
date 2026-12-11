
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events");
$totalEvents = mysqli_fetch_assoc($q1)['total'];

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM registrations WHERE student_id=?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$totalRegistered = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM registrations WHERE student_id=? AND attendance='Present'");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$totalPresent = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>
<body>

<?php include '../includes/student_sidebar.php'; ?>

<main class="main-content">
    <h1>Student Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Student'); ?>!</p>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Events</h3>
            <h2><?php echo $totalEvents; ?></h2>
        </div>

        <div class="stat-card">
            <h3>My Registrations</h3>
            <h2><?php echo $totalRegistered; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Events Attended</h3>
            <h2><?php echo $totalPresent; ?></h2>
        </div>
    </div>

    <div class="panel">
        <h2>Quick Actions</h2>
        <!-- <a href="view_events.php" class="btn">Explore Events</a> -->
        <a href="events.php" class="btn">Explore Events</a>
        <a href="my_events.php" class="btn">My Events</a>
    </div>
</main>

</body>
</html>
