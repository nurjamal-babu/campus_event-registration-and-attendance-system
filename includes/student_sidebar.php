
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="brand">
        <span>◆</span> Campus Event
    </div>

    <div class="nav-label">Student Menu</div>

    <a href="dashboard.php"
       class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        Dashboard
    </a>

    <a href="events.php"
       class="<?php echo $current_page == 'events.php' ? 'active' : ''; ?>">
        Browse Events
    </a>

    <a href="my_events.php"
       class="<?php echo $current_page == 'my_events.php' ? 'active' : ''; ?>">
        My Registered Events
    </a>

    <!-- <div class="nav-label">Account</div> -->

    <a href="../logout.php">↪ Logout</a>

</aside>
