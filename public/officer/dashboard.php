<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Officer Dashboard</title>
    <link rel='stylesheet' href='../assets/style2.css'>
</head>
<body>
<?php
require_once __DIR__ . '/../../config/helpers.php';
require_officer();

$me = current_officer();
global $mysqli;

$step_id = (int)$me['step_id'];

$q = $mysqli->query(
    'SELECT scp.*, s.matric_no, s.first_name, s.last_name, cs.step_no, cs.step_name 
     FROM student_clearance_progress scp 
     JOIN students s ON s.id = scp.student_id 
     JOIN clearance_steps cs ON cs.id = scp.step_id 
     WHERE scp.step_id = ' . $step_id . ' 
     ORDER BY scp.updated_at DESC'
);

$approved = [];
$pending  = [];
$rejected = [];

while ($r = $q->fetch_assoc()) {
    if ($r['status'] === 'approved') {
        $approved[] = $r;
    } elseif ($r['status'] === 'rejected') {
        $rejected[] = $r;
    } else {
        $pending[] = $r;
    }
}

// Render table rows
function renderTable($rows, $showActions = true) {
    foreach ($rows as $r) {
        echo "<tr>";
        echo "<td>" . e(trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? ''))) . "</td>";
        echo "<td>" . e($r['matric_no']) . "</td>";
        echo "<td>" . e($r['status']) . "</td>";
        echo "<td>" . e($r['updated_at']) . "</td>";

        // Receipt column
        $dir = __DIR__ . '/../uploads/' . $r['student_id'] . '/' . $r['step_id'];
        $url = '../uploads/' . $r['student_id'] . '/' . $r['step_id'] . '/';
        if (is_dir($dir)) {
            $files = array_values(array_filter(scandir($dir), function ($x) {
                return $x != '.' && $x != '..';
            }));
            if (count($files)) {
                $links = [];
                foreach ($files as $f) {
                    $links[] = '<a href="' . $url . e($f) . '" target="_blank">View</a>';
                }
                echo "<td>" . implode(' ', $links) . "</td>";
            } else {
                echo "<td><span class='small'>No file</span></td>";
            }
        } else {
            echo "<td><span class='small'>No file</span></td>";
        }

        // Action buttons (only for pending)
        if ($showActions) {
            echo "<td>
                    <form method='post' action='act.php' class='grid'>
                        <input type='hidden' name='student_id' value='" . (int)$r['student_id'] . "'>
                        <input type='hidden' name='step_id' value='" . (int)$r['step_id'] . "'>
                        <label>
                            Comment
                            <textarea class='input' name='comment' rows='2' placeholder='Optional'></textarea>
                        </label>
                        <div>
                            <button name='action' value='approve' class='btn ok'>Approve</button>
                            <button name='action' value='reject' class='btn bad'>Reject</button>
                        </div>
                    </form>
                  </td>";
        } else {
            echo "<td>-</td>";
        }

        echo "</tr>";
    }
}
?>

<nav class='nav'>
    <strong>Officer: Step <?php echo e($me['step_no']); ?> - <?php echo e($me['step_name']); ?></strong>
    <span class='spacer'></span>
    <a class='btn' href='../logout.php'>Logout</a>
</nav>

<div class='container'>

    <!-- Pending -->
    <div class='card'>
        <h3>Pending Submissions</h3>
        <table class='table'>
            <thead>
                <tr>
                    <th>Student</th><th>Matric</th><th>Status</th><th>Updated</th><th>Receipt</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php renderTable($pending, true); ?>
            </tbody>
        </table>
    </div>

    <!-- Approved -->
    <div class='card' style="margin-top:20px;">
        <h3>Approved Submissions</h3>
        <table class='table'>
            <thead>
                <tr>
                    <th>Student</th><th>Matric</th><th>Status</th><th>Updated</th><th>Receipt</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php renderTable($approved, false); ?>
            </tbody>
        </table>
    </div>

    <!-- Rejected -->
    <div class='card' style="margin-top:20px;">
        <h3>Rejected Submissions</h3>
        <table class='table'>
            <thead>
                <tr>
                    <th>Student</th><th>Matric</th><th>Status</th><th>Updated</th><th>Receipt</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php renderTable($rejected, false); ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
