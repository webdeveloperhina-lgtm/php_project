<?php
include "../db.php";
include "payment_module_bootstrap.php";
ensurePaymentsTable($conn);

function scalarValue($conn, $sql, $key, $default = 0)
{
    $q = mysqli_query($conn, $sql);
    if ($q && $row = mysqli_fetch_assoc($q)) {
        return (float)($row[$key] ?? $default);
    }
    return (float)$default;
}

function tableExists($conn, $table)
{
    $tableEsc = mysqli_real_escape_string($conn, $table);
    $q = mysqli_query($conn, "SHOW TABLES LIKE '$tableEsc'");
    return $q && mysqli_num_rows($q) > 0;
}

$caseCounts = ['running' => 0, 'closed' => 0];
$paymentTotals = ['collected' => 0, 'due' => 0];
$appointments = 0;
$tasksSummary = ['pending' => 0, 'progress' => 0, 'completed' => 0];
$monthlyAppointments = [];

$caseCounts['running'] = (int) scalarValue($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Running'", 'total', 0);
$caseCounts['closed'] = (int) scalarValue($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Closed'", 'total', 0);
$appointments = (int) scalarValue($conn, "SELECT COUNT(*) AS total FROM appointments", 'total', 0);
$paymentTotals['collected'] = scalarValue($conn, "SELECT COALESCE(SUM(paid_amount),0) AS val FROM payments", 'val', 0);
$paymentTotals['due'] = scalarValue($conn, "SELECT COALESCE(SUM(due_amount),0) AS val FROM payments", 'val', 0);

if (tableExists($conn, 'tasks')) {
    $qt = mysqli_query(
        $conn,
        "SELECT
            SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending_count,
            SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) AS progress_count,
            SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed_count
         FROM tasks"
    );
    if ($qt && $tr = mysqli_fetch_assoc($qt)) {
        $tasksSummary['pending'] = (int)($tr['pending_count'] ?? 0);
        $tasksSummary['progress'] = (int)($tr['progress_count'] ?? 0);
        $tasksSummary['completed'] = (int)($tr['completed_count'] ?? 0);
    }
}

$monthMap = [];
for ($i = 5; $i >= 0; $i--) {
    $key = date('Y-m', strtotime("-$i month"));
    $label = date('M y', strtotime("-$i month"));
    $monthMap[$key] = ['label' => $label, 'count' => 0];
}

$qm = mysqli_query(
    $conn,
    "SELECT DATE_FORMAT(appointment_date, '%Y-%m') AS ym, COUNT(*) AS total
     FROM appointments
     WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY DATE_FORMAT(appointment_date, '%Y-%m')
     ORDER BY ym ASC"
);
if ($qm) {
    while ($mr = mysqli_fetch_assoc($qm)) {
        $ym = $mr['ym'];
        if (isset($monthMap[$ym])) {
            $monthMap[$ym]['count'] = (int)$mr['total'];
        }
    }
}
$monthlyAppointments = array_values($monthMap);

$maxMonthly = 1;
foreach ($monthlyAppointments as $m) {
    if ($m['count'] > $maxMonthly) {
        $maxMonthly = $m['count'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reports</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;}
        .content{margin:24px;background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);}
        .cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:14px;}
        .cardx{padding:14px;border-radius:10px;color:#fff;}
        .cardx h4{margin:0 0 6px;font-size:13px;opacity:.9;}
        .cardx b{font-size:24px;}
        .c1{background:#2563eb;}.c2{background:#16a34a;}.c3{background:#f59e0b;}.c4{background:#dc2626;}
        .box{margin-top:18px;border:1px solid #e2e8f0;border-radius:10px;padding:14px;}
        .box h3{margin:0 0 10px;}
        .finance-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;}
        .fcard{border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc;}
        .fcard span{display:block;font-size:12px;color:#64748b;margin-bottom:4px;}
        .fcard b{font-size:22px;color:#0f172a;}
        .chart-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:14px;}
        .bar-list{display:flex;flex-direction:column;gap:10px;}
        .bar-row{display:grid;grid-template-columns:130px 1fr auto;gap:10px;align-items:center;}
        .bar-track{height:14px;background:#e2e8f0;border-radius:999px;overflow:hidden;}
        .bar-fill{height:100%;border-radius:999px;}
        .b-blue{background:#2563eb;}
        .b-green{background:#16a34a;}
        .b-orange{background:#f59e0b;}
        .b-red{background:#dc2626;}
        .small-muted{font-size:12px;color:#64748b;}
        .month-chart{display:flex;align-items:flex-end;gap:10px;height:210px;padding:10px 6px 4px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;}
        .month-col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:6px;}
        .month-bar{width:100%;max-width:42px;background:linear-gradient(180deg,#2563eb,#1d4ed8);border-radius:8px 8px 4px 4px;min-height:6px;}
        .month-label{font-size:11px;color:#334155;}
        .month-value{font-size:11px;font-weight:700;color:#0f172a;}
        @media (max-width:992px){.cards{grid-template-columns:1fr 1fr}.content{margin:12px;}}
        @media (max-width:768px){.cards{grid-template-columns:1fr}.chart-grid{grid-template-columns:1fr}.bar-row{grid-template-columns:110px 1fr auto;}.finance-cards{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="content">
    <h2>Reports Overview</h2>
    <div class="cards">
        <div class="cardx c1"><h4>Running Cases</h4><b><?= $caseCounts['running']; ?></b></div>
        <div class="cardx c2"><h4>Closed Cases</h4><b><?= $caseCounts['closed']; ?></b></div>
        <div class="cardx c3"><h4>Total Appointments</h4><b><?= $appointments; ?></b></div>
        <div class="cardx c4"><h4>Payment Due</h4><b>Rs. <?= number_format($paymentTotals['due'], 0); ?></b></div>
    </div>

    <div class="box">
        <h3>Finance Snapshot</h3>
        <div class="finance-cards">
            <div class="fcard">
                <span>Total Collected</span>
                <b>Rs. <?= number_format($paymentTotals['collected'], 2); ?></b>
            </div>
            <div class="fcard">
                <span>Total Due</span>
                <b>Rs. <?= number_format($paymentTotals['due'], 2); ?></b>
            </div>
            <div class="fcard">
                <span>Generated On</span>
                <b style="font-size:18px;"><?= date('Y-m-d H:i'); ?></b>
            </div>
        </div>
    </div>

    <div class="chart-grid">
        <div class="box">
            <h3>Cases & Tasks Bar Chart</h3>
            <?php
            $caseTotal = max(1, $caseCounts['running'] + $caseCounts['closed']);
            $taskTotal = max(1, $tasksSummary['pending'] + $tasksSummary['progress'] + $tasksSummary['completed']);
            ?>
            <div class="bar-list">
                <div class="bar-row">
                    <span>Running Cases</span>
                    <div class="bar-track"><div class="bar-fill b-blue" style="width: <?= round(($caseCounts['running'] / $caseTotal) * 100); ?>%;"></div></div>
                    <strong><?= $caseCounts['running']; ?></strong>
                </div>
                <div class="bar-row">
                    <span>Closed Cases</span>
                    <div class="bar-track"><div class="bar-fill b-green" style="width: <?= round(($caseCounts['closed'] / $caseTotal) * 100); ?>%;"></div></div>
                    <strong><?= $caseCounts['closed']; ?></strong>
                </div>
                <div class="bar-row">
                    <span>Pending Tasks</span>
                    <div class="bar-track"><div class="bar-fill b-red" style="width: <?= round(($tasksSummary['pending'] / $taskTotal) * 100); ?>%;"></div></div>
                    <strong><?= $tasksSummary['pending']; ?></strong>
                </div>
                <div class="bar-row">
                    <span>In Progress</span>
                    <div class="bar-track"><div class="bar-fill b-orange" style="width: <?= round(($tasksSummary['progress'] / $taskTotal) * 100); ?>%;"></div></div>
                    <strong><?= $tasksSummary['progress']; ?></strong>
                </div>
                <div class="bar-row">
                    <span>Completed Tasks</span>
                    <div class="bar-track"><div class="bar-fill b-green" style="width: <?= round(($tasksSummary['completed'] / $taskTotal) * 100); ?>%;"></div></div>
                    <strong><?= $tasksSummary['completed']; ?></strong>
                </div>
            </div>
            <p class="small-muted">Live data source: `cases` + `tasks` tables</p>
        </div>

        <div class="box">
            <h3>Last 6 Months Appointments</h3>
            <div class="month-chart">
                <?php foreach ($monthlyAppointments as $m) { ?>
                    <?php $h = max(6, (int)round(($m['count'] / $maxMonthly) * 160)); ?>
                    <div class="month-col">
                        <div class="month-value"><?= (int)$m['count']; ?></div>
                        <div class="month-bar" style="height: <?= $h; ?>px;"></div>
                        <div class="month-label"><?= htmlspecialchars($m['label']); ?></div>
                    </div>
                <?php } ?>
            </div>
            <p class="small-muted">Live data source: `appointments.appointment_date`</p>
        </div>
    </div>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
