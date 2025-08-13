<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Students</title>
    <!-- Fixed: relative CSS path -->
    <link rel='stylesheet' href='../assets/style.css'>
</head>
<body>
<?php
require_once __DIR__ . '/../../config/helpers.php';
require_admin();
global $mysqli;

$rows = $mysqli->query('SELECT * FROM students ORDER BY created_at DESC');
?>

<nav class='nav'>
    <!-- Fixed: relative back link -->
    <a href='dashboard.php'>← Back</a>
    <span class='spacer'></span>
    <!-- Fixed: relative logout link -->
    <a class='btn' href='../logout.php'>Logout</a>
</nav>

<div class='container card'>
    <h3>Students</h3>
    <table class='table'>
        <thead>
            <tr>
                <th>Name</th>
                <th>Matric</th>
                <th>Department</th>
                <th>Joined</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($s = $rows->fetch_assoc()):
            $q = $mysqli->query(
                'SELECT SUM(status=\'approved\') a, COUNT(*) c 
                 FROM student_clearance_progress 
                 WHERE student_id=' . (int)$s['id']
            );
            $p = $q->fetch_assoc();
            $a = (int)($p['a'] ?? 0);
            $c = (int)($p['c'] ?? 0);
        ?>
            <tr>
                <td><?php echo e(trim(($s['first_name'] ?: '') . ' ' . $s['last_name'])); ?></td>
                <td><?php echo e($s['matric_no']); ?></td>
                <td><?php echo e($s['department']); ?></td>
                <td><?php echo e($s['created_at']); ?></td>
                <td><?php echo $c ? intval($a * 100 / $c) : 0; ?>%</td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
