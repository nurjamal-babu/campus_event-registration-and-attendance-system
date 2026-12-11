
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "
SELECT
    events.id,
    events.title,
    events.event_date,

    COUNT(registrations.id) AS total_students,

    SUM(CASE
        WHEN registrations.attendance = 'Present'
        THEN 1 ELSE 0
    END) AS present,

    SUM(CASE
        WHEN registrations.attendance = 'Absent'
        THEN 1 ELSE 0
    END) AS absent,

    SUM(CASE
        WHEN registrations.id IS NOT NULL
        AND (registrations.attendance IS NULL
        OR registrations.attendance NOT IN ('Present','Absent'))
        THEN 1 ELSE 0
    END) AS not_marked

FROM events

LEFT JOIN registrations
ON events.id = registrations.event_id

GROUP BY events.id, events.title, events.event_date

ORDER BY events.event_date DESC
";

$result = mysqli_query($conn, $query);

$total_events = 0;
$total_students = 0;
$total_present = 0;
$total_absent = 0;

$reports = [];

while ($row = mysqli_fetch_assoc($result)) {

    $total_events++;
    $total_students += (int)$row['total_students'];
    $total_present += (int)$row['present'];
    $total_absent += (int)$row['absent'];

    $row['percentage'] = $row['total_students'] > 0
        ? round(($row['present'] / $row['total_students']) * 100, 1)
        : 0;

    $reports[] = $row;
}

$overall_percentage = $total_students > 0
    ? round(($total_present / $total_students) * 100, 1)
    : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report | Campus Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>

    <style>
        .report-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 8px;
            min-width: 100px;
        }

        .report-bar-fill {
            height: 100%;
            background: #4f46e5;
            border-radius: 20px;
        }

        .report-number {
            font-size: 28px;
            font-weight: 800;
            color: #4f46e5;
            margin-top: 10px;
        }

        @media print {
            .sidebar, .topbar button, .no-print {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 10px;
            }

            body {
                background: white;
            }

            .panel, .stat-card {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main">

    <div class="topbar">

        <div>
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

            <h1>Attendance Reports</h1>

            <p class="page-subtitle">
                Monitor event participation and attendance statistics.
            </p>
        </div>

        <button class="btn no-print" onclick="window.print()">
            Print Report
        </button>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Events</div>
            <div class="report-number"><?php echo $total_events; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Registrations</div>
            <div class="report-number"><?php echo $total_students; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Present Students</div>
            <div class="report-number" style="color:#16a34a;">
                <?php echo $total_present; ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Absent Students</div>
            <div class="report-number" style="color:#dc2626;">
                <?php echo $total_absent; ?>
            </div>
        </div>

    </div>

    <div class="panel">

        <h2 class="panel-title">Overall Attendance Rate</h2>

        <h1 style="font-size:38px;color:#4f46e5;">
            <?php echo $overall_percentage; ?>%
        </h1>

        <div class="report-bar" style="height:13px;">
            <div class="report-bar-fill"
                 style="width:<?php echo $overall_percentage; ?>%;height:13px;">
            </div>
        </div>

        <p class="page-subtitle" style="margin-top:12px;">
            Present students out of total registrations.
        </p>

    </div>

    <div class="panel">

        <h2 class="panel-title">Event-wise Attendance Report</h2>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Not Marked</th>
                        <th>Attendance Rate</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($reports) > 0) { ?>

                    <?php foreach ($reports as $row) { ?>

                    <tr>

                        <td>
                            <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                        </td>

                        <td><?php echo htmlspecialchars($row['event_date']); ?></td>

                        <td><?php echo $row['total_students']; ?></td>

                        <td>
                            <span class="status status-present">
                                <?php echo $row['present']; ?>
                            </span>
                        </td>

                        <td>
                            <span class="status status-absent">
                                <?php echo $row['absent']; ?>
                            </span>
                        </td>

                        <td>
                            <span class="status status-pending">
                                <?php echo $row['not_marked']; ?>
                            </span>
                        </td>

                        <td>

                            <strong><?php echo $row['percentage']; ?>%</strong>

                            <div class="report-bar">
                                <div class="report-bar-fill"
                                    style="width:<?php echo $row['percentage']; ?>%;">
                                </div>
                            </div>

                        </td>

                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">
                            No Attendance Records Found.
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
