
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

function getCount($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

$totalEvents = getCount($conn, "SELECT COUNT(*) AS total FROM events");
$totalStudents = getCount($conn, "SELECT COUNT(*) AS total FROM users WHERE role='student'");
$totalRegistrations = getCount($conn, "SELECT COUNT(*) AS total FROM registrations");
$totalAttendance = getCount($conn, "SELECT COUNT(*) AS total FROM registrations WHERE attendance='Present'");

$recentEvents = mysqli_query($conn,
    "SELECT * FROM events ORDER BY created_at DESC LIMIT 5"
);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Campus Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>

<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main">

    <div class="topbar">
        <div>
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <h1>Dashboard Overview</h1>
            <p class="page-subtitle">Welcome back, Administrator!</p>
        </div>

        <div>
            <strong>Admin Panel</strong>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Events</div>
            <h2><?php echo $totalEvents; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Students</div>
            <h2><?php echo $totalStudents; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-label">Registrations</div>
            <h2><?php echo $totalRegistrations; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Attendance</div>
            <h2><?php echo $totalAttendance; ?></h2>
        </div>

    </div>

    <div class="panel">

        <h2 class="panel-title">Recent Campus Events</h2>

        <div class="table-wrap">
            <table>

                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($recentEvents) > 0) { ?>

                    <?php while ($event = mysqli_fetch_assoc($recentEvents)) { ?>

                    <tr>
                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                        <td><?php echo htmlspecialchars($event['event_time']); ?></td>
                        <td><?php echo htmlspecialchars($event['location']); ?></td>
                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4">No events available.</td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</main>

</body>
</html>
