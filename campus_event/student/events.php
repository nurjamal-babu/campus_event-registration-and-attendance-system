
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Registration process
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['event_id'])) {

    $event_id = (int) $_POST['event_id'];

    if ($event_id <= 0) {
        $message = "Invalid event!";
        $message_type = "error";
    } else {
        $check = mysqli_prepare($conn,
            "SELECT id FROM events WHERE id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $event_id);
        mysqli_stmt_execute($check);
        $event_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($event_result) == 0) {
            $message = "Event not found!";
            $message_type = "error";
        } else {

            $stmt = mysqli_prepare($conn,
                "INSERT INTO registrations (student_id, event_id)
                 VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "ii", $student_id, $event_id);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Registration Successful!";
                $message_type = "success";
            } else {
                if (mysqli_stmt_errno($stmt) == 1062) {
                    $message = "You have already registered for this event!";
                } else {
                    $message = "Registration failed!";
                    $message_type = "error";
                }
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}

// Fetch upcoming events
$sql = "SELECT e.*, r.id AS registration_id
        FROM events e
        LEFT JOIN registrations r
        ON e.id = r.event_id AND r.student_id = ?
        WHERE e.event_date >= CURDATE()
        ORDER BY e.event_date ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$events = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Campus Events</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>

<body>

<?php include '../includes/student_sidebar.php'; ?>

<main class="main-content">

    <div class="topbar">
        <div>
            <h1>Browse Campus Events</h1>
            <p class="page-subtitle">
                Discover upcoming campus events and register to participate.
            </p>
        </div>

        <a href="my_events.php" class="btn">
            My Registered Events
        </a>
    </div>

    <?php if ($message != "") { ?>
        <div class="alert <?php echo htmlspecialchars($message_type); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="event-grid">

        <?php if (mysqli_num_rows($events) > 0) { ?>

            <?php while ($event = mysqli_fetch_assoc($events)) { ?>

                <div class="event-card">

                    <h3>
                        <?php echo htmlspecialchars($event['title']); ?>
                    </h3>

                    <p class="event-description">
                        <?php echo nl2br(htmlspecialchars($event['description'] ?? 'No description available.')); ?>
                    </p>

                    <div class="event-info">
                        <p>
                            <b>Date:</b>
                            <?php echo htmlspecialchars($event['event_date']); ?>
                        </p>

                        <p>
                            <b>Time:</b>
                            <?php echo htmlspecialchars($event['event_time']); ?>
                        </p>

                        <p>
                            <b>Location:</b>
                            <?php echo htmlspecialchars($event['location']); ?>
                        </p>
                    </div>

                    <div class="event-action">

                        <?php if ($event['registration_id'] !== null) { ?>

                            <span class="status status-present">
                                Already Registered
                            </span>

                        <?php } else { ?>

                            <form method="POST">
                                <input type="hidden"
                                       name="event_id"
                                       value="<?php echo (int)$event['id']; ?>">

                                <button type="submit" class="btn">
                                    Register Now
                                </button>
                            </form>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="panel">
                <h3>No Upcoming Events Available</h3>
                <p>Please check again later.</p>
            </div>

        <?php } ?>

    </div>

</main>

</body>
</html>
