
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = trim($_POST['location']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO events
        (title, description, event_date, event_time, location)
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $title, $description, $event_date,
        $event_time, $location
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Event created successfully!";
        $message_type = "success";
    } else {
        $message = "Event creation failed!";
        $message_type = "error";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Event | Campus Event</title>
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
            <h1>Create New Event</h1>
            <p class="page-subtitle">Add a new campus event to the platform.</p>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">Event Information</h2>

        <?php if ($message != "") { ?>
            <div class="alert">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" class="form-card" style="max-width:100%;box-shadow:none;padding:0;">

            <div class="form-group">
                <label>Event Title</label>
                <input type="text" name="title" class="form-control"
                    placeholder="Enter event title" required>
            </div>

            <div class="form-group">
                <label>Event Description</label>
                <textarea name="description" class="form-control"
                    rows="5" placeholder="Describe your event..." required></textarea>
            </div>

            <div class="form-group">
                <label>Event Date</label>
                <input type="date" name="event_date"
                    class="form-control" required>
            </div>

            <div class="form-group">
                <label>Event Time</label>
                <input type="time" name="event_time"
                    class="form-control" required>
            </div>

            <div class="form-group">
                <label>Event Location</label>
                <input type="text" name="location"
                    class="form-control"
                    placeholder="Enter event location" required>
            </div>

            <button type="submit" class="btn">
                + Create Event
            </button>

            <a href="manage_events.php" class="btn btn-secondary">
                Manage Events
            </a>

        </form>
    </div>

</main>

</body>
</html>
