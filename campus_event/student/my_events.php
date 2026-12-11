
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn,
    "SELECT events.*, registrations.attendance,
            registrations.registered_at
     FROM registrations
     INNER JOIN events
     ON registrations.event_id = events.id
     WHERE registrations.student_id = ?
     ORDER BY registrations.registered_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Registered Events</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>

<body>

<?php include '../includes/student_sidebar.php'; ?>

<main class="main-content">

    <div class="topbar">
        <div>
            <h1>My Registered Events</h1>
            <p class="page-subtitle">
                View your registered campus events and attendance status.
            </p>
        </div>

        <a href="events.php" class="btn">Explore Events</a>
    </div>

    <div class="panel">

        <h2 class="panel-title">Registration History</h2>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Attendance</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <?php
                        $attendance = $row['attendance'] ?? 'Not Marked';

                        if ($attendance == 'Present') {
                            $statusClass = 'status-present';
                        } elseif ($attendance == 'Absent') {
                            $statusClass = 'status-absent';
                        } else {
                            $statusClass = 'status-pending';
                        }
                        ?>

                        <tr>
                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['event_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['event_time']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['location']); ?>
                            </td>

                            <td>
                                <span class="status <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($attendance); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['registered_at'] ?? 'N/A'); ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px;">
                            <h3>No Registered Events Yet</h3>
                            <p>You have not registered for any event.</p>
                            <br>
                            <a href="events.php" class="btn">
                                Browse Events
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</main>

</body>
</html>
