
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="brand">
        <span>◆</span> Campus Event
    </div>

    <div class="nav-label">Main Menu</div>

    <a href="dashboard.php"
       class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        Dashboard
    </a>

    <!-- <div class="nav-label">Event Management</div> -->

    <a href="create_event.php"
       class="<?php echo $current_page == 'create_event.php' ? 'active' : ''; ?>">
        Create Event
    </a>

    <a href="manage_events.php"
       class="<?php echo $current_page == 'manage_events.php' ? 'active' : ''; ?>">
        Manage Events
    </a>

    <!-- <div class="nav-label">Attendance</div> -->

    <a href="attendance.php"
       class="<?php echo $current_page == 'attendance.php' ? 'active' : ''; ?>">
        Mark Attendance
    </a>

    <a href="attendance_report.php"
       class="<?php echo $current_page == 'attendance_report.php' ? 'active' : ''; ?>">
        Attendance Report
    </a>

    <!-- <div class="nav-label">Account</div> -->

    <a href="../logout.php"> Logout -> </a>

</aside>
