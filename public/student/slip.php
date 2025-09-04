<?php
require_once __DIR__ . '/../../config/helpers.php';
require_student();
$me = current_student();
global $mysqli;

$q = $mysqli->query(
    'SELECT scp.status, cs.step_no, cs.step_name
     FROM student_clearance_progress scp
     JOIN clearance_steps cs ON cs.id = scp.step_id
     WHERE scp.student_id = ' . (int)$me['id'] . '
     ORDER BY cs.step_no ASC'
);

$allApproved = true;
$steps = [];

while ($r = $q->fetch_assoc()) {
    $steps[] = $r;
    if ($r['status'] !== 'approved') {
        $allApproved = false;
    }
}

// Map your database steps to official clearance departments
$departmentMap = [
    'Head of Department' => 'HEAD OF DEPARTMENT OR ASSISTANT DIRECTOR',
    'Faculty Officer' => 'FACULTY OFFICER/SECRETARY', 
    'Library' => 'UNIVERSITY LIBRARIAN',
    'Exams Office' => 'EXAMINATIONS AND RECORDS OFFICE',
    'Bursary' => 'BURSARY',
    'Sports Council' => 'SPORTS COUNCIL',
    'Alumni Association' => 'ALUMNI ASSOCIATION',
    'Internal Audit' => 'INTERNAL AUDIT',
    'Students Affairs' => 'STUDENTS\' AFFAIRS OFFICE'
];
?>
<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Clearance Form - Ekiti State University</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Times+New+Roman:wght@400;700&display=swap');
        
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            color: #000;
        }
        
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 2px solid #000;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        .university-name {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        
        .registry {
            font-size: 14px;
            margin: 5px 0;
        }
        
        .form-title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0 5px 0;
            text-transform: uppercase;
        }
        
        .student-info {
            margin: 20px 0;
            line-height: 1.8;
            font-size: 14px;
        }
        
        .info-row {
            display: flex;
            margin: 8px 0;
        }
        
        .info-label {
            width: 200px;
            font-weight: bold;
        }
        
        .clearance-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 13px;
        }
        
        .clearance-table th,
        .clearance-table td {
            border: 2px solid #000;
            padding: 12px 8px;
            text-align: left;
            vertical-align: top;
        }
        
        .clearance-table th {
            background: #f0f0f0;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .department-col {
            width: 250px;
        }
        
        .checkbox-col {
            width: 80px;
            text-align: center;
        }
        
        .signature-col {
            width: 180px;
        }
        
        .checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid #000;
            display: inline-block;
            margin: 0 5px;
            position: relative;
        }
        
        .checkbox.checked::after {
            content: '✓';
            position: absolute;
            top: -2px;
            left: 2px;
            font-size: 16px;
            font-weight: bold;
        }
        
        .signature-area {
            min-height: 40px;
            border-bottom: 1px solid #ccc;
            margin-bottom: 5px;
            padding: 5px;
            font-style: italic;
            color: #0066cc;
        }
        
        .date-area {
            font-size: 12px;
            color: #666;
        }
        
        .footer {
            margin-top: 30px;
            border-top: 2px solid #000;
            padding-top: 15px;
            font-size: 12px;
        }
        
        .entitlement {
            margin: 10px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .status-complete {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-incomplete {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media print {
            body { background: white; padding: 0; }
            .form-container { box-shadow: none; border: 2px solid #000; }
            .no-print { display: none !important; }
        }
        
        .print-buttons {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            background: #0056b3;
        }
        
        .small-text {
            font-size: 11px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class='form-container'>
    <div class='header'>
        <div style='display: flex; align-items: center; justify-content: space-between;'>
            <!-- <div style='width: 60px; height: 60px; border: 2px solid #000; display: flex; align-items: center; justify-content: center;'> -->
               <image src="../assets/eksulogo.png" width="200px" height="100px" alt="logo"/> 
            <!-- </div> -->
            <div style='flex: 1; text-align: center;'>
                <h1 class='university-name'>EKITI STATE UNIVERSITY, ADO-EKITI</h1>
                <div class='registry'>REGISTRY</div>
                <div class='form-title'>CLEARANCE FORM FOR FINAL YEAR STUDENTS</div>
            </div>
            <div style='width: 60px; height: 60px; border: 2px solid #000; display: flex; align-items: center; justify-content: center;'>
                <span style='font-size: 10px;'>No.</span>
            </div>
        </div>
    </div>

    <div class='small-text' style='margin: 15px 0; line-height: 1.4;'>
        Each student must complete this form in duplicate before being cleared by the Registry. 
        Each Department in the University must have complied with all laid down conditions in their 
        examination/clearance rules before attesting as well as the student respecting the Official.
    </div>

    <div class='student-info'>
        <div class='info-row'>
            <span class='info-label'>NAME OF GRADUATING STUDENT:</span>
            <span style='border-bottom: 1px solid #000; flex: 1; margin-left: 10px; padding-left: 5px;'>
                <?php echo e(strtoupper(($me['first_name'] ?: '') . ' ' . $me['last_name'])); ?>
            </span>
        </div>
        
        <div style='display: flex; margin: 8px 0;'>
            <div style='flex: 1; margin-right: 20px;'>
                <span class='info-label'>MATRIC NO:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo e($me['matric_no']); ?>
                </span>
            </div>
            <div style='flex: 1;'>
                <span class='info-label'>FACULTY:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo e($me['faculty'] ?? 'SCIENCE'); ?>
                </span>
            </div>
        </div>
        
        <div style='display: flex; margin: 8px 0;'>
            <div style='flex: 1; margin-right: 20px;'>
                <span class='info-label'>YEAR OF ADMISSION:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo e($me['year_of_admission'] ?? date('Y') - 4); ?>
                </span>
            </div>
            <div style='flex: 1;'>
                <span class='info-label'>DEPARTMENT:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo e($me['department']); ?>
                </span>
            </div>
        </div>
        
        <div style='display: flex; margin: 8px 0;'>
            <div style='flex: 1; margin-right: 20px;'>
                <span class='info-label'>DEGREE/COURSE:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo e($me['degree'] ?? 'B.Sc.'); ?>
                </span>
            </div>
            <div style='flex: 1;'>
                <span class='info-label'>YEAR OF GRADUATION:</span>
                <span style='border-bottom: 1px solid #000; margin-left: 10px; padding-left: 5px; display: inline-block; width: 150px;'>
                    <?php echo date('Y'); ?>
                </span>
            </div>
        </div>
    </div>

    <div style='text-align: center; margin: 15px 0;'>
        <span style='border: 2px solid #000; padding: 5px 15px; display: inline-block;'>
            <strong>CLEARED / NOT CLEARED</strong>
        </span>
        <span style='border: 2px solid #000; padding: 5px 15px; display: inline-block; margin-left: 20px;'>
            <strong>SIGN AND STAMP</strong>
        </span>
    </div>

    <?php if (!$allApproved): ?>
        <div class='status-badge status-incomplete no-print'>⚠️ CLEARANCE INCOMPLETE - Complete all steps before printing</div>
    <?php else: ?>
        <div class='status-badge status-complete no-print'>✅ ALL CLEARANCE STEPS COMPLETED</div>
    <?php endif; ?>

    <table class='clearance-table'>
        <tbody>
            <?php 
            // Default departments if no steps in database
            $defaultDepartments = [
                'HEAD OF DEPARTMENT OR ASSISTANT DIRECTOR',
                'FACULTY OFFICER/SECRETARY', 
                'UNIVERSITY LIBRARIAN',
                'EXAMINATIONS AND RECORDS OFFICE',
                'BURSARY',
                'SPORTS COUNCIL',
                'ALUMNI ASSOCIATION',
                'INTERNAL AUDIT',
                'STUDENTS\' AFFAIRS OFFICE'
            ];
            
            $displaySteps = [];
            if (!empty($steps)) {
                foreach ($steps as $step) {
                    $deptName = $departmentMap[$step['step_name']] ?? strtoupper($step['step_name']);
                    $displaySteps[] = [
                        'name' => $deptName,
                        'status' => $step['status'],
                        'approved' => $step['status'] === 'approved'
                    ];
                }
            } else {
                foreach ($defaultDepartments as $dept) {
                    $displaySteps[] = [
                        'name' => $dept,
                        'status' => 'pending',
                        'approved' => false
                    ];
                }
            }
            
            foreach ($displaySteps as $step): 
            ?>
            <tr>
                <td class='department-col'>
                    <strong><?php echo e($step['name']); ?></strong>
                    <div class='small-text'>(Items lost/broken/damaged etc)</div>
                </td>
                <td class='checkbox-col'>
                    <div class='checkbox <?php echo $step['approved'] ? 'checked' : ''; ?>'></div>
                    <p><?php echo $step['approved'] ? 'CLEARED' : 'NOT CLEARED'; ?></p>
                    <!-- <div class='checkbox'></div> -->
                   

                </td>
                <td class='signature-col'>
                    <?php if ($step['approved']): ?>
                    <div class='signature-area'>
                        <?php echo $step['status'] === 'approved' ? 'CLEARED - ' . date('d/m/Y') : ''; ?>
                    </div>
                    <div class='date-area'>Date: <?php echo $step['approved'] ? date('d/m/Y') : '_______'; ?></div>
                    <?php else: ?>
                    <div class='signature-area'></div>
                    <div class='date-area'>Date: _______</div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class='footer'>
        <div class='entitlement'>
            <strong>S/he/He is entitled to:</strong>
        </div>
        <div style='margin-left: 20px; line-height: 1.6;'>
            (i) &nbsp;&nbsp;&nbsp; Final Examination Result<br>
            (ii) &nbsp;&nbsp;&nbsp; NYSC Call-up/Exclusion Letter<br>
            (iii) &nbsp;&nbsp;&nbsp; Caution Deposit Refund
        </div>
        
        <div style='display: flex; justify-content: space-between; margin-top: 30px;'>
            <div>
                <div style='border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px;'></div>
                <div class='small-text'>Student's Affairs Officer</div>
            </div>
            <div>
                <div>Date: ____________</div>
            </div>
        </div>
    </div>

    <div class='print-buttons no-print'>
        <button class='btn' onclick='window.print()'>🖨️ Print / Save as PDF</button>
        <a class='btn' href='dashboard.php'>← Back to Dashboard</a>
    </div>
</div>

</body>
</html>