<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Admin Dashboard</title>
    <!-- Fixed: relative CSS path -->
    <link rel='stylesheet' href='../assets/style2.css'>
</head>
<body>
<?php
require_once __DIR__ . '/../../config/helpers.php';
require_admin();

$me = current_admin();
global $mysqli;

// Stats
$total = $mysqli->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'] ?? 0;
$done  = $mysqli->query(
    "SELECT COUNT(*) c 
     FROM (
        SELECT student_id, SUM(status='approved') a, COUNT(*) c 
        FROM student_clearance_progress 
        GROUP BY student_id 
        HAVING a = c
     ) t"
)->fetch_assoc()['c'] ?? 0;

// Steps
$steps = $mysqli->query('SELECT * FROM clearance_steps ORDER BY step_no ASC');
?>

<nav class='nav'>
    <strong> <a href="../index.html">Admin</a></strong>
    <span class='spacer'></span>
    <!-- Fixed: relative logout link -->
    <a class='btn' href='../logout.php'>Logout</a>
</nav>

<div class='container grid cols-2'>
    <div class='card'>
        <h3>Overview</h3>
        <p class='small'>
            Students: <strong><?php echo $total; ?></strong> •
            Completed: <strong><?php echo $done; ?></strong>
        </p>
        <!-- Fixed: relative link to students.php -->
        <a class='btn' href='students.php'>View Students</a>
    </div>

    <div class='card'>
        <h3>Steps</h3>
        <table class='table'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Step</th>
                    <th>Requires Receipt</th>
                    <th>Officer</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($s = $steps->fetch_assoc()): 
                $off = $mysqli->query(
                    'SELECT name,email 
                     FROM officers 
                     WHERE step_id = ' . (int)$s['id'] . ' 
                     LIMIT 1'
                )->fetch_assoc();
            ?>
                <tr>
                    <td><?php echo e($s['step_no']); ?></td>
                    <td><?php echo e($s['step_name']); ?></td>
                    <td><?php echo $s['requires_payment'] ? 'Yes' : 'No'; ?></td>
                    <td>
                        <?php
                        echo $off
                            ? e($off['name'] . ' (' . $off['email'] . ')')
                            : '<span class="small">Unassigned</span>';
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
