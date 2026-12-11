
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Delete Event
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {

    $delete_id = (int)$_POST['delete_id'];

    // Remove registrations first
    $stmt = mysqli_prepare($conn,
        "DELETE FROM registrations WHERE event_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Remove event
    $stmt = mysqli_prepare($conn,
        "DELETE FROM events WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $delete_id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Event deleted successfully!";
    } else {
        $message = "Unable to delete event!";
    }

    mysqli_stmt_close($stmt);
}

$events = mysqli_query($conn,
    "SELECT events.*,
     (SELECT COUNT(*) FROM registrations
      WHERE registrations.event_id = events.id) AS total_students
     FROM events
     ORDER BY events.event_date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Events | Campus Event</title>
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
            <h1>Manage Events</h1>
            <p class="page-subtitle">View and manage all campus events.</p>
        </div>

        <a href="create_event.php" class="btn">+ Add Event</a>
    </div>

    <?php if ($message != "") { ?>
        <div class="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="panel">

        <h2 class="panel-title">All Campus Events</h2>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Registrations</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($events) > 0) { ?>

                    <?php while ($event = mysqli_fetch_assoc($events)) { ?>

                    <tr>

                        <td>
                            <strong><?php echo htmlspecialchars($event['title']); ?></strong>
                            <br>
                            <small style="color:#64748b;">
                                <?php echo htmlspecialchars($event['description']); ?>
                            </small>
                        </td>

                        <td><?php echo htmlspecialchars($event['event_date']); ?></td>

                        <td><?php echo htmlspecialchars($event['event_time']); ?></td>

                        <td><?php echo htmlspecialchars($event['location']); ?></td>

                        <td>
                            <span class="status status-present">
                                <?php echo $event['total_students']; ?> Students
                            </span>
                        </td>

                        <td>

                            <form method="POST" class="delete-form">

                                <input type="hidden" name="delete_id"
                                    value="<?php echo $event['id']; ?>">

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6" style="text-align:center;">
                            No Events Found.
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
