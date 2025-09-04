<?php
require_once __DIR__ . '/../../config/helpers.php';
require_student();

$me = current_student();
global $mysqli;

$q = $mysqli->query(
    'SELECT scp.*, cs.step_no, cs.step_name, cs.requires_payment 
     FROM student_clearance_progress scp 
     JOIN clearance_steps cs ON cs.id = scp.step_id 
     WHERE scp.student_id = ' . (int)$me['id'] . ' 
     ORDER BY cs.step_no ASC'
);

$rows = [];
while ($r = $q->fetch_assoc()) {
    $rows[] = $r;
}

$unlock_step_no = null;
foreach ($rows as $r) {
    if ($r['status'] !== 'approved') {
        $unlock_step_no = (int)$r['step_no'];
        break;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Student Dashboard</title>
    <!-- Fixed: relative path to assets -->
    <link rel='stylesheet' href="../assets/style2.css">
</head>
<body>
    <nav class='nav'>
        <a href="../index.html">
            <img src="../assets/eksulogo.png" alt="EKSU Logo" style="height: 40px; width: auto;"/>
        </a>
        <span class='spacer'></span>
        <a href='dashboard.php' class="btn secondary">Dashboard</a>
        <a href='slip.php' class="btn secondary">Final Slip</a>
        <a class='btn' href='../logout.php'>Logout</a>
    </nav>

    <div class='container grid cols-2'>
        <div class='card'>
            <h3>Welcome, <?php echo e($me['first_name'] ?: $me['last_name']); ?> (<?php echo e($me['matric_no']); ?>)</h3>
            <p class='small'>Complete each step in order. Upload receipts where required.</p>

            <?php foreach ($rows as $r): ?>
                <div class='status-row'>
                    <div>
                        <div>
                            <strong>Step <?php echo e($r['step_no']); ?>:</strong> <?php echo e($r['step_name']); ?>
                        </div>
                        <div class='small'>
                            Last update: <?php echo e($r['updated_at']); ?> 
                            <?php echo $r['requires_payment'] ? '• Requires receipt' : ''; ?>
                        </div>
                        <?php if (!empty($r['officer_comment'])): ?>
                            <div class='small'>Officer: <?php echo e($r['officer_comment']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if ($r['status'] == 'approved'): ?>
                            <span class='badge ok'>Approved</span>
                        <?php elseif ($r['status'] == 'rejected'): ?>
                            <span class='badge bad'>Rejected</span>
                        <?php else: ?>
                            <span class='badge wait'>Pending</span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ((int)$r['step_no'] === (int)$unlock_step_no): ?>
                    <form method='post' action='upload.php' enctype='multipart/form-data' style='margin:8px 0 16px'>
                        <input type='hidden' name='step_id' value='<?php echo (int)$r['step_id']; ?>'>
                        <?php if ($r['requires_payment']): ?>
                            <label>
                                Upload Receipt (PDF/JPG/PNG)
                                <input class='input' type='file' name='file' required>
                            </label>
                        <?php else: ?>
                            <label>
                                Upload Supporting Doc (optional)
                                <input class='input' type='file' name='file'>
                            </label>
                        <?php endif; ?>
                        <button class='btn primary'>Submit for Review</button>
                    </form>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class='card'>
            <h3>Overall Status</h3>
            <p>
                <?php if ($unlock_step_no === null): ?>
                    🎉 All steps approved. You can print your clearance slip.
                <?php else: ?>
                    Currently on <strong>Step <?php echo e($unlock_step_no); ?></strong>.
                <?php endif; ?>
            </p>
            <a class='btn ok' href='slip.php'>Open Clearance Slip</a>
        </div>
    </div>

    <footer>© EKSU Clearance System</footer>
</body>
</html>
