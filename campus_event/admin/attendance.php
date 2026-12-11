
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$selected_event = isset($_POST['event_id'])
    ? (int)$_POST['event_id']
    : (isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0);

// Save Attendance
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST['attendance']) && $selected_event > 0) {

    $stmt = mysqli_prepare($conn,
        "UPDATE registrations
         SET attendance = ?
         WHERE id = ? AND event_id = ?"
    );

    foreach ($_POST['attendance'] as $registration_id => $status) {

        if (!in_array($status, ['Present', 'Absent'], true)) {
            continue;
        }

        $registration_id = (int)$registration_id;

        mysqli_stmt_bind_param(
            $stmt, "sii",
            $status, $registration_id, $selected_event
        );

        mysqli_stmt_execute($stmt);
    }

    mysqli_stmt_close($stmt);

    $message = "Attendance Updated Successfully!";
}

$events = mysqli_query($conn,
    "SELECT id, title, event_date
     FROM events ORDER BY event_date DESC"
);

$students = null;

if ($selected_event > 0) {

    $stmt = mysqli_prepare($conn,
        "SELECT registrations.id AS registration_id,
                users.name,
                users.email,
                registrations.attendance
         FROM registrations
         INNER JOIN users
         ON registrations.student_id = users.id
         WHERE registrations.event_id = ?
         ORDER BY users.name ASC"
    );

    mysqli_stmt_bind_param($stmt, "i", $selected_event);
    mysqli_stmt_execute($stmt);

    $students = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance | Campus Event</title>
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
            <h1>Attendance Management</h1>
            <p class="page-subtitle">Manage student event attendance.</p>
        </div>
    </div>

    <?php if ($message != "") { ?>
        <div class="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="panel">

        <h2 class="panel-title">Select Campus Event</h2>

        <form method="GET">

            <div class="form-group">

                <label>Select Event</label>

                <select name="event_id" class="form-control" required>

                    <option value="">-- Choose an Event --</option>

                    <?php while ($event = mysqli_fetch_assoc($events)) { ?>

                        <option value="<?php echo $event['id']; ?>"
                            <?php echo $selected_event == $event['id'] ? 'selected' : ''; ?>>

                            <?php echo htmlspecialchars($event['title']); ?>
                            - <?php echo htmlspecialchars($event['event_date']); ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <button type="submit" class="btn">
                View Registered Students →
            </button>

        </form>

    </div>

    <?php if ($students !== null) { ?>

    <div class="panel">

        <h2 class="panel-title">Registered Students</h2>

        <form method="POST">

            <input type="hidden" name="event_id"
                value="<?php echo $selected_event; ?>">

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email Address</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($students) > 0) { ?>

                        <?php while ($student = mysqli_fetch_assoc($students)) { ?>

                        <tr>

                            <td>
                                <strong><?php echo htmlspecialchars($student['name']); ?></strong>
                            </td>

                            <td><?php echo htmlspecialchars($student['email']); ?></td>

                            <td>

                                <select
                                    name="attendance[<?php echo $student['registration_id']; ?>]"
                                    class="form-control"
                                    style="max-width:180px;">

                                    <option value="Present"
                                        <?php echo $student['attendance'] == 'Present' ? 'selected' : ''; ?>>
                                        Present
                                    </option>

                                    <option value="Absent"
                                        <?php echo $student['attendance'] == 'Absent' ? 'selected' : ''; ?>>
                                        Absent
                                    </option>

                                </select>

                            </td>

                        </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="3" style="text-align:center;">
                                No Registered Students Found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <?php if (mysqli_num_rows($students) > 0) { ?>

                <br>

                <button type="submit" name="save" class="btn btn-success">
                    ✓ Save Attendance
                </button>

            <?php } ?>

        </form>

    </div>

    <?php } ?>

</main>

</body>
</html>
