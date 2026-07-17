<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

require 'connection.php';
include 'payment_module_bootstrap.php';
ensurePaymentsTable($conn);

/* ===== SAFE DEFAULT VALUES (Warnings fix) ===== */
$pendingCases   = 0;
$closedCases    = 0;
$totalClients   = 0;
$consultations  = 0;
$paymentCollected = 0;
$paymentDue = 0;
$upcomingHearings = [];
$upcomingHearingsMode = 'strict';
$todayAppointments = [];
$urgentHearings = [];
$todayAppointmentsMode = 'today';
$urgentHearingsMode = 'strict';
$latestInquiries = [];
$courtWorkload = [];
$weeklyAppointments = 0;
$monthlyBlogs = 0;
$pendingTasks = 0;
$inProgressTasks = 0;
$completedTasks = 0;
$dueRecoveryCount = 0;
$monthlyAppointments = [];
$todayAppointmentCount = 0;
$todayConsultationCount = 0;
$todayInquiryCount = 0;

/* ===== Total Blogs Count ===== */
$listing_query  = "SELECT * FROM blog_posts";
$listing_result = mysqli_query($conn, $listing_query);
$listingcount   = $listing_result ? mysqli_num_rows($listing_result) : 0;

/* ===== Live Cards Count ===== */
$case_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Running'");
if ($case_result && $case_row = mysqli_fetch_assoc($case_result)) {
    $pendingCases = (int) $case_row['total'];
}

$closed_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Closed'");
if ($closed_result && $closed_row = mysqli_fetch_assoc($closed_result)) {
    $closedCases = (int) $closed_row['total'];
}

$client_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='Approved'");
if ($client_result && $client_row = mysqli_fetch_assoc($client_result)) {
    $totalClients = (int) $client_row['total'];
}

$consultTableExists = mysqli_query($conn, "SHOW TABLES LIKE 'consultation'");
$consultationTablePresent = ($consultTableExists && mysqli_num_rows($consultTableExists) > 0);
if ($consultationTablePresent) {
    $consult_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM consultation");
} else {
    $consult_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");
}
if ($consult_result && $consult_row = mysqli_fetch_assoc($consult_result)) {
    $consultations = (int) $consult_row['total'];
}

$consultColumns = [];
if ($consultationTablePresent) {
    $consultColQ = mysqli_query($conn, "SHOW COLUMNS FROM consultation");
    if ($consultColQ) {
        while ($cc = mysqli_fetch_assoc($consultColQ)) {
            $consultColumns[] = $cc['Field'];
        }
    }
}
$consultationHasDate = in_array('appointment_date', $consultColumns, true);
$consultationHasCreatedAt = in_array('created_at', $consultColumns, true);
if ($consultationTablePresent) {
    if ($consultationHasDate) {
        $today_consult_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM consultation WHERE appointment_date = CURDATE()");
    } elseif ($consultationHasCreatedAt) {
        $today_consult_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM consultation WHERE DATE(created_at) = CURDATE()");
    } else {
        $today_consult_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM consultation");
    }
    if ($today_consult_count_q && $today_consult_count_r = mysqli_fetch_assoc($today_consult_count_q)) {
        $todayConsultationCount = (int)$today_consult_count_r['total'];
    }
}

$pay_result = mysqli_query($conn, "SELECT COALESCE(SUM(paid_amount),0) AS total_collected, COALESCE(SUM(due_amount),0) AS total_due FROM payments");
if ($pay_result && $pay_row = mysqli_fetch_assoc($pay_result)) {
    $paymentCollected = (float) $pay_row['total_collected'];
    $paymentDue = (float) $pay_row['total_due'];
}

$hearing_query = "SELECT case_number, client_name, case_title, next_hearing
                  FROM cases
                  WHERE status='Running'
                    AND next_hearing >= CURDATE()
                    AND next_hearing <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                  ORDER BY next_hearing ASC
                  LIMIT 6";
$hearing_result = mysqli_query($conn, $hearing_query);
if ($hearing_result) {
    while ($h = mysqli_fetch_assoc($hearing_result)) {
        $upcomingHearings[] = $h;
    }
}
if (empty($upcomingHearings)) {
    $upcomingHearingsMode = 'nearest';
    $nearest_upcoming_query = "SELECT case_number, client_name, case_title, next_hearing
                               FROM cases
                               WHERE status='Running'
                               ORDER BY ABS(DATEDIFF(next_hearing, CURDATE())) ASC, next_hearing ASC
                               LIMIT 6";
    $nearest_upcoming_result = mysqli_query($conn, $nearest_upcoming_query);
    if ($nearest_upcoming_result) {
        while ($h = mysqli_fetch_assoc($nearest_upcoming_result)) {
            $upcomingHearings[] = $h;
        }
    }
}
if (empty($upcomingHearings)) {
    $next_hearing_query = "SELECT case_number, client_name, case_title, next_hearing
                           FROM cases
                           WHERE status='Running'
                             AND next_hearing >= CURDATE()
                           ORDER BY next_hearing ASC
                           LIMIT 6";
    $next_hearing_result = mysqli_query($conn, $next_hearing_query);
    if ($next_hearing_result) {
        while ($h = mysqli_fetch_assoc($next_hearing_result)) {
            $upcomingHearings[] = $h;
        }
    }
}

$today_query = "SELECT name, appointment_date, message, status
                FROM appointments
                WHERE appointment_date = CURDATE()
                ORDER BY id DESC
                LIMIT 5";
$today_result = mysqli_query($conn, $today_query);
if ($today_result) {
    while ($t = mysqli_fetch_assoc($today_result)) {
        $todayAppointments[] = $t;
    }
}
$todayAppointmentCount = count($todayAppointments);
$todayAppointmentsMode = 'today';
if (empty($todayAppointments)) {
    $todayAppointmentsMode = 'upcoming';
    $next_appt_query = "SELECT name, appointment_date, message, status
                        FROM appointments
                        WHERE appointment_date >= CURDATE()
                        ORDER BY appointment_date ASC, id DESC
                        LIMIT 5";
    $next_appt_result = mysqli_query($conn, $next_appt_query);
    if ($next_appt_result) {
        while ($t = mysqli_fetch_assoc($next_appt_result)) {
            $todayAppointments[] = $t;
        }
    }
}

$inquiryTableExists = mysqli_query($conn, "SHOW TABLES LIKE 'inquiries'");
if ($inquiryTableExists && mysqli_num_rows($inquiryTableExists) > 0) {
    $inquiryColumns = [];
    $inqColQ = mysqli_query($conn, "SHOW COLUMNS FROM inquiries");
    if ($inqColQ) {
        while ($ic = mysqli_fetch_assoc($inqColQ)) {
            $inquiryColumns[] = $ic['Field'];
        }
    }
    $inquiryHasCreatedAt = in_array('created_at', $inquiryColumns, true);
    if ($inquiryHasCreatedAt) {
        $today_inquiry_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM inquiries WHERE DATE(created_at) = CURDATE()");
    } else {
        $today_inquiry_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM inquiries");
    }
    if ($today_inquiry_count_q && $today_inquiry_count_r = mysqli_fetch_assoc($today_inquiry_count_q)) {
        $todayInquiryCount = (int)$today_inquiry_count_r['total'];
    }

    $latest_inquiry_q = mysqli_query(
        $conn,
        "SELECT name, mobile, message, created_at FROM inquiries ORDER BY id DESC LIMIT 5"
    );
    if ($latest_inquiry_q) {
        while ($inq = mysqli_fetch_assoc($latest_inquiry_q)) {
            $latestInquiries[] = $inq;
        }
    }
}

$urgent_query = "SELECT case_number, client_name, case_title, court_name, next_hearing
                 FROM cases
                 WHERE status='Running'
                   AND next_hearing >= CURDATE()
                   AND next_hearing <= DATE_ADD(CURDATE(), INTERVAL 2 DAY)
                 ORDER BY next_hearing ASC
                 LIMIT 8";
$urgent_result = mysqli_query($conn, $urgent_query);
if ($urgent_result) {
    while ($u = mysqli_fetch_assoc($urgent_result)) {
        $urgentHearings[] = $u;
    }
}
$urgentHearingsMode = 'strict';
if (empty($urgentHearings)) {
    $urgentHearingsMode = 'nearest';
    $nearest_query = "SELECT case_number, client_name, case_title, court_name, next_hearing
                      FROM cases
                      WHERE status='Running'
                      ORDER BY ABS(DATEDIFF(next_hearing, CURDATE())) ASC, next_hearing ASC
                      LIMIT 8";
    $nearest_result = mysqli_query($conn, $nearest_query);
    if ($nearest_result) {
        while ($u = mysqli_fetch_assoc($nearest_result)) {
            $urgentHearings[] = $u;
        }
    }
}

$court_query = "SELECT court_name, COUNT(*) AS total
                FROM cases
                WHERE status='Running'
                GROUP BY court_name
                ORDER BY total DESC
                LIMIT 5";
$court_result = mysqli_query($conn, $court_query);
if ($court_result) {
    while ($c = mysqli_fetch_assoc($court_result)) {
        $courtWorkload[] = $c;
    }
}

$week_appt_query = "SELECT COUNT(*) AS total
                    FROM appointments
                    WHERE appointment_date >= CURDATE()
                      AND appointment_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$week_appt_result = mysqli_query($conn, $week_appt_query);
if ($week_appt_result && $wr = mysqli_fetch_assoc($week_appt_result)) {
    $weeklyAppointments = (int)$wr['total'];
}

$month_blog_query = "SELECT COUNT(*) AS total
                     FROM blog_posts
                     WHERE YEAR(created_at) = YEAR(CURDATE())
                       AND MONTH(created_at) = MONTH(CURDATE())";
$month_blog_result = mysqli_query($conn, $month_blog_query);
if ($month_blog_result && $mr = mysqli_fetch_assoc($month_blog_result)) {
    $monthlyBlogs = (int)$mr['total'];
}

$due_count_query = "SELECT COUNT(*) AS total
                    FROM payments
                    WHERE due_amount > 0";
$due_count_result = mysqli_query($conn, $due_count_query);
if ($due_count_result && $dr = mysqli_fetch_assoc($due_count_result)) {
    $dueRecoveryCount = (int)$dr['total'];
}

$task_exists_q = mysqli_query($conn, "SHOW TABLES LIKE 'tasks'");
if ($task_exists_q && mysqli_num_rows($task_exists_q) > 0) {
    $task_q = mysqli_query(
        $conn,
        "SELECT
            SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending_total,
            SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) AS progress_total,
            SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed_total
         FROM tasks"
    );
    if ($task_q && $tr = mysqli_fetch_assoc($task_q)) {
        $pendingTasks = (int)($tr['pending_total'] ?? 0);
        $inProgressTasks = (int)($tr['progress_total'] ?? 0);
        $completedTasks = (int)($tr['completed_total'] ?? 0);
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
    while ($m = mysqli_fetch_assoc($qm)) {
        if (isset($monthMap[$m['ym']])) {
            $monthMap[$m['ym']]['count'] = (int)$m['total'];
        }
    }
}
$monthlyAppointments = array_values($monthMap);

$caseTotal = max(1, $pendingCases + $closedCases);
$taskTotal = max(1, $pendingTasks + $inProgressTasks + $completedTasks);
$collectBase = max(1, $paymentCollected + $paymentDue);
$runningPercent = (int) round(($pendingCases / $caseTotal) * 100);
$closedPercent = (int) round(($closedCases / $caseTotal) * 100);
$collectPercent = (int) round(($paymentCollected / $collectBase) * 100);
$taskProgressPercent = (int) round((($inProgressTasks + $completedTasks) / $taskTotal) * 100);

$maxCourtLoad = 1;
foreach ($courtWorkload as $cw) {
    if ((int)$cw['total'] > $maxCourtLoad) {
        $maxCourtLoad = (int)$cw['total'];
    }
}

$maxMonthCount = 1;
foreach ($monthlyAppointments as $ma) {
    if ($ma['count'] > $maxMonthCount) {
        $maxMonthCount = (int)$ma['count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Advocate Admin Panel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600|Quicksand:300,400,500" rel="stylesheet">
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- CSS (ONLY ONE FRAMEWORK) -->
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        .sb2 { margin-top: 8px !important; }
        .sb2-2 { padding-top: 22px !important; }
        .sb2-2-2 { margin-bottom: 8px; }
        .welcome-box { margin-bottom: 14px; }
        .welcome-box p { color: #64748b; margin-top: 4px; }

        .analytics-shell{
            background:#f8fafc;
            border:1px solid #dbe3ef;
            border-radius:18px;
            padding:16px;
            box-shadow:0 10px 22px rgba(2, 6, 23, 0.05);
        }
        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:14px;
            margin-bottom:14px;
        }
        .kpi-link{
            text-decoration:none;
            color:inherit;
            display:block;
        }
        .kpi-card{
            border-radius:14px;
            color:#fff;
            padding:14px 16px;
            min-height:92px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 8px 16px rgba(15,23,42,0.12);
        }
        .kpi-card .kpi-title{font-size:13px;opacity:.94;letter-spacing:.2px;}
        .kpi-card .kpi-value{font-size:36px;font-weight:700;line-height:1.05;}
        .kpi-card i{font-size:26px;background:rgba(255,255,255,0.18);padding:11px;border-radius:12px;}
        .kpi-blue{background:linear-gradient(135deg,#3b82f6,#2563eb);}
        .kpi-green{background:linear-gradient(135deg,#22c55e,#16a34a);}
        .kpi-orange{background:linear-gradient(135deg,#f59e0b,#ea580c);}
        .kpi-red{background:linear-gradient(135deg,#ef4444,#dc2626);}

        .analytics-grid{
            display:grid;
            grid-template-columns:1.2fr 1fr 1fr;
            gap:14px;
        }
        .panel{
            background:#fff;
            border:1px solid #dce5f1;
            border-radius:14px;
            padding:14px;
            box-shadow:0 6px 14px rgba(15,23,42,0.05);
        }
        .panel h3{
            margin:0 0 12px;
            font-size:20px;
            color:#0f172a;
            font-weight:700;
        }
        .mini-note{font-size:12px;color:#64748b;}

        .pie-wrap{
            display:grid;
            grid-template-columns:150px 1fr;
            gap:14px;
            align-items:center;
        }
        .pie{
            width:150px;height:150px;border-radius:50%;
            background:
                conic-gradient(
                    #16a34a 0 <?= $runningPercent; ?>%,
                    #ef4444 <?= $runningPercent; ?>% 100%
                );
            position:relative;
            margin:0 auto;
        }
        .pie:before{
            content:'';
            position:absolute;
            inset:22px;
            background:#fff;
            border-radius:50%;
            border:1px solid #e2e8f0;
        }
        .legend{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px;}
        .legend li{display:flex;align-items:center;justify-content:space-between;font-size:13px;}
        .dot{width:10px;height:10px;border-radius:50%;display:inline-block;margin-right:6px;}
        .d-green{background:#16a34a;} .d-red{background:#ef4444;}

        .gauge{
            width:100%;
            max-width:190px;
            aspect-ratio:1/1;
            border-radius:50%;
            margin:0 auto 10px;
            background:
                radial-gradient(circle at center, #fff 48%, transparent 49%),
                conic-gradient(#10b981 0 <?= $collectPercent; ?>%, #fde68a <?= $collectPercent; ?>% 100%);
            display:flex;align-items:center;justify-content:center;
        }
        .gauge b{font-size:28px;color:#0f172a;}
        .metric-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:10px;
        }
        .metric{
            border:1px solid #e2e8f0;border-radius:11px;padding:9px;background:#f8fafc;
        }
        .metric span{display:block;font-size:11px;color:#64748b;}
        .metric b{font-size:20px;color:#0f172a;}

        .signal-list{display:flex;flex-direction:column;gap:9px;}
        .sig-row{display:grid;grid-template-columns:130px 1fr auto;gap:8px;align-items:center;}
        .sig-track{height:10px;background:#e2e8f0;border-radius:999px;overflow:hidden;}
        .sig-fill{height:100%;border-radius:999px;}
        .sig-green{background:#16a34a;} .sig-orange{background:#f59e0b;} .sig-blue{background:#2563eb;}

        .bottom-grid{
            display:grid;
            grid-template-columns:1.2fr 1fr;
            gap:14px;
            margin-top:14px;
        }
        .bars{
            height:200px;
            display:flex;
            align-items:flex-end;
            gap:11px;
            padding:12px;
            border:1px solid #e2e8f0;
            border-radius:12px;
            background:#f8fafc;
        }
        .bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;}
        .bar{width:100%;max-width:34px;border-radius:9px 9px 4px 4px;background:linear-gradient(180deg,#60a5fa,#2563eb);min-height:8px;}
        .bar-v{font-size:11px;font-weight:700;}
        .bar-l{font-size:11px;color:#475569;}

        .court-list{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;}
        .court-list li{
            border:1px solid #e2e8f0;border-radius:10px;padding:9px;background:#f8fafc;
            display:grid;grid-template-columns:1fr auto;gap:8px;align-items:center;
        }
        .court-list small{display:block;color:#64748b;font-size:12px;}
        .pill{
            background:#dbeafe;color:#1d4ed8;border-radius:999px;padding:3px 9px;font-size:12px;font-weight:700;
        }
        .feed-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
            margin-top:14px;
            align-items:start;
        }
        .feed-grid .panel{
            height:auto;
            align-self:start;
        }
        .feed-list{
            list-style:none;
            margin:0;
            padding:0;
            display:flex;
            flex-direction:column;
            gap:8px;
        }
        .feed-list li{
            border:1px solid #e2e8f0;
            border-radius:10px;
            padding:9px;
            background:#f8fafc;
        }
        .feed-top{
            display:flex;
            justify-content:space-between;
            gap:8px;
            align-items:center;
            font-size:12px;
            color:#64748b;
            margin-bottom:4px;
        }
        .feed-main{
            font-size:14px;
            color:#0f172a;
            font-weight:600;
            line-height:1.35;
        }
        .feed-sub{
            margin-top:4px;
            font-size:12px;
            color:#475569;
        }
        .status-pill{
            border-radius:999px;
            padding:2px 8px;
            font-size:11px;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.4px;
            display:inline-block;
        }
        .status-pending{background:#fff7ed;color:#c2410c;}
        .status-approved{background:#ecfdf3;color:#166534;}
        .status-rejected{background:#fef2f2;color:#b91c1c;}
        .status-default{background:#f1f5f9;color:#334155;}

        @media (max-width: 1100px){
            .kpi-grid{grid-template-columns:1fr 1fr;}
            .analytics-grid{grid-template-columns:1fr;}
            .bottom-grid{grid-template-columns:1fr;}
            .feed-grid{grid-template-columns:1fr;}
        }
        @media (max-width: 768px){
            .sb2 { margin-top: 58px !important; }
            .sb2-2 { padding-top: 14px !important; }
            .kpi-grid{grid-template-columns:1fr;}
            .pie-wrap{grid-template-columns:1fr;}
            .kpi-card{min-height:86px;}
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="sb2">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="sb2-2">

            <!-- Breadcrumb -->
            <div class="sb2-2-2">
                <ul>
                    <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active-bre"><a href="#">Dashboard</a></li>
                </ul>
            </div>

            <!-- Welcome -->
            <div class="welcome-box">
                <h2>Welcome Back, Advocate!</h2>
                <p>Manage your practice at a glance.</p>
            </div>


            <div class="analytics-shell">
                <div class="kpi-grid">
                    <a class="kpi-link" href="blogs.php">
                    <div class="kpi-card kpi-blue">
                        <div>
                            <div class="kpi-title">Total Blogs</div>
                            <div class="kpi-value"><?php echo $listingcount; ?></div>
                        </div>
                        <i class="fa fa-pencil-square-o"></i>
                    </div>
                    </a>
                    <a class="kpi-link" href="cases.php">
                    <div class="kpi-card kpi-green">
                        <div>
                            <div class="kpi-title">Running Cases</div>
                            <div class="kpi-value"><?php echo $pendingCases; ?></div>
                        </div>
                        <i class="fa fa-gavel"></i>
                    </div>
                    </a>
                    <a class="kpi-link" href="client.php">
                    <div class="kpi-card kpi-orange">
                        <div>
                            <div class="kpi-title">Approved Clients</div>
                            <div class="kpi-value"><?php echo $totalClients; ?></div>
                        </div>
                        <i class="fa fa-users"></i>
                    </div>
                    </a>
                    <a class="kpi-link" href="payments.php">
                    <div class="kpi-card kpi-red">
                        <div>
                            <div class="kpi-title">Collected</div>
                            <div class="kpi-value">Rs. <?php echo number_format($paymentCollected, 0); ?></div>
                        </div>
                        <i class="fa fa-inr"></i>
                    </div>
                    </a>
                </div>

                <div class="analytics-grid">
                    <div class="panel">
                        <h3>Case Distribution</h3>
                        <div class="pie-wrap">
                            <div style="max-width:180px;margin:0 auto;">
                                <canvas id="casePieChart" width="180" height="180"></canvas>
                            </div>
                            <ul class="legend">
                                <li><span><span class="dot d-green"></span>Running Cases</span><strong><?php echo $pendingCases; ?></strong></li>
                                <li><span><span class="dot d-red"></span>Closed Cases</span><strong><?php echo $closedCases; ?></strong></li>
                                <li><span>Running %</span><strong><?php echo $runningPercent; ?>%</strong></li>
                                <li><span>Closed %</span><strong><?php echo $closedPercent; ?>%</strong></li>
                            </ul>
                        </div>
                        <p class="mini-note">Live source: cases table status wise.</p>
                    </div>

                    <div class="panel">
                        <h3>Collection Gauge</h3>
                        <div style="max-width:190px;margin:0 auto 10px;">
                            <canvas id="collectionGaugeChart" width="190" height="190"></canvas>
                        </div>
                        <div class="metric-grid">
                            <div class="metric"><span>Due Amount</span><b>Rs. <?php echo number_format($paymentDue, 0); ?></b></div>
                            <div class="metric"><span>Recovered</span><b>Rs. <?php echo number_format($paymentCollected, 0); ?></b></div>
                            <div class="metric"><span>Due Cases</span><b><?php echo $dueRecoveryCount; ?></b></div>
                            <div class="metric"><span>Weekly Appointments</span><b><?php echo $weeklyAppointments; ?></b></div>
                        </div>
                    </div>

                    <div class="panel">
                        <h3>Task Momentum</h3>
                        <canvas id="taskMomentumChart" height="150"></canvas>
                        <p class="mini-note">Execution score: <?php echo $taskProgressPercent; ?>%</p>
                    </div>
                </div>

                <div class="bottom-grid">
                    <div class="panel">
                        <h3>Appointments Trend (6 Months)</h3>
                        <canvas id="appointmentsTrendChart" height="130"></canvas>
                    </div>

                    <div class="panel">
                        <h3>Top Courts Workload</h3>
                        <canvas id="courtWorkloadChart" height="160"></canvas>
                    </div>
                </div>

                <div class="feed-grid">
                    <div class="panel">
                        <h3>Upcoming Hearings (7 Days)</h3>
                        <?php if ($upcomingHearingsMode === 'nearest') { ?>
                            <p class="mini-note" style="margin-bottom:8px;">No hearings in next 7 days. Showing nearest hearings.</p>
                        <?php } ?>
                        <ul class="feed-list">
                            <?php if (!empty($upcomingHearings)) { ?>
                                <?php foreach ($upcomingHearings as $hear) { ?>
                                    <li>
                                        <div class="feed-top">
                                            <span><?php echo htmlspecialchars((string)($hear['case_number'] ?? '')); ?></span>
                                            <span><?php echo htmlspecialchars((string)($hear['next_hearing'] ?? '')); ?></span>
                                        </div>
                                        <div class="feed-main"><?php echo htmlspecialchars((string)($hear['client_name'] ?? '')); ?></div>
                                        <div class="feed-sub"><?php echo htmlspecialchars((string)($hear['case_title'] ?? '')); ?></div>
                                    </li>
                                <?php } ?>
                            <?php } else { ?>
                                <li><div class="feed-main">No hearings found.</div></li>
                            <?php } ?>
                        </ul>
                    </div>

                    <div class="panel">
                        <h3>Urgent Hearings (48 Hours)</h3>
                        <?php if ($urgentHearingsMode === 'nearest') { ?>
                            <p class="mini-note" style="margin-bottom:8px;">No hearings inside 48 hours. Showing nearest hearings.</p>
                        <?php } ?>
                        <ul class="feed-list">
                            <?php if (!empty($urgentHearings)) { ?>
                                <?php foreach ($urgentHearings as $urgent) { ?>
                                    <li>
                                        <div class="feed-top">
                                            <span><?php echo htmlspecialchars((string)($urgent['case_number'] ?? '')); ?></span>
                                            <span><?php echo htmlspecialchars((string)($urgent['next_hearing'] ?? '')); ?></span>
                                        </div>
                                        <div class="feed-main"><?php echo htmlspecialchars((string)($urgent['client_name'] ?? '')); ?></div>
                                        <div class="feed-sub">
                                            <?php echo htmlspecialchars((string)($urgent['case_title'] ?? '')); ?>
                                            <?php if (!empty($urgent['court_name'])) { ?>
                                                | <?php echo htmlspecialchars((string)$urgent['court_name']); ?>
                                            <?php } ?>
                                        </div>
                                    </li>
                                <?php } ?>
                            <?php } else { ?>
                                <li><div class="feed-main">No hearings found.</div></li>
                            <?php } ?>
                        </ul>
                    </div>

                    <div class="panel">
                        <h3>Today Appointments</h3>
                        <?php if ($todayAppointmentsMode === 'upcoming') { ?>
                            <p class="mini-note" style="margin-bottom:8px;">No entries for today. Showing next upcoming appointments.</p>
                        <?php } ?>
                        <p class="mini-note" style="margin-bottom:8px;">
                            Today Counts | Appointments: <b><?php echo (int)$todayAppointmentCount; ?></b> |
                            Consultations: <b><?php echo (int)$todayConsultationCount; ?></b> |
                            Inquiries: <b><?php echo (int)$todayInquiryCount; ?></b>
                        </p>
                        <ul class="feed-list">
                            <?php if (!empty($todayAppointments)) { ?>
                                <?php foreach ($todayAppointments as $appt) { ?>
                                    <?php
                                    $stRaw = (string)($appt['status'] ?? '');
                                    $stLower = strtolower($stRaw);
                                    $stClass = 'status-default';
                                    if ($stLower === 'pending') {
                                        $stClass = 'status-pending';
                                    } elseif ($stLower === 'approved') {
                                        $stClass = 'status-approved';
                                    } elseif ($stLower === 'rejected') {
                                        $stClass = 'status-rejected';
                                    }
                                    ?>
                                    <li>
                                        <div class="feed-top">
                                            <span><?php echo htmlspecialchars((string)($appt['appointment_date'] ?? '')); ?></span>
                                            <span class="status-pill <?php echo $stClass; ?>"><?php echo htmlspecialchars($stRaw !== '' ? $stRaw : 'N/A'); ?></span>
                                        </div>
                                        <div class="feed-main"><?php echo htmlspecialchars((string)($appt['name'] ?? '')); ?></div>
                                        <div class="feed-sub"><?php echo htmlspecialchars((string)($appt['message'] ?? '')); ?></div>
                                    </li>
                                <?php } ?>
                            <?php } else { ?>
                                <li><div class="feed-main">No appointments available.</div></li>
                            <?php } ?>
                        </ul>
                    </div>

                    <div class="panel">
                        <h3>Latest Inquiries</h3>
                        <ul class="feed-list">
                            <?php if (!empty($latestInquiries)) { ?>
                                <?php foreach ($latestInquiries as $inq) { ?>
                                    <li>
                                        <div class="feed-top">
                                            <span><?php echo htmlspecialchars((string)($inq['created_at'] ?? '')); ?></span>
                                            <span><?php echo htmlspecialchars((string)($inq['mobile'] ?? '')); ?></span>
                                        </div>
                                        <div class="feed-main"><?php echo htmlspecialchars((string)($inq['name'] ?? '')); ?></div>
                                        <div class="feed-sub"><?php echo htmlspecialchars((string)($inq['message'] ?? '')); ?></div>
                                    </li>
                                <?php } ?>
                            <?php } else { ?>
                                <li><div class="feed-main">No inquiries found.</div></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/custom.js"></script>
<script>
const casePieCtx = document.getElementById('casePieChart');
if (casePieCtx) {
  new Chart(casePieCtx, {
    type: 'doughnut',
    data: {
      labels: ['Running', 'Closed'],
      datasets: [{
        data: [<?= (int)$pendingCases ?>, <?= (int)$closedCases ?>],
        backgroundColor: ['#16a34a', '#ef4444'],
        borderWidth: 0
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      cutout: '68%'
    }
  });
}

const collectionGaugeCtx = document.getElementById('collectionGaugeChart');
if (collectionGaugeCtx) {
  new Chart(collectionGaugeCtx, {
    type: 'doughnut',
    data: {
      labels: ['Collected', 'Due'],
      datasets: [{
        data: [<?= (float)$paymentCollected ?>, <?= (float)$paymentDue ?>],
        backgroundColor: ['#10b981', '#fde68a'],
        borderWidth: 0
      }]
    },
    options: {
      plugins: {
        legend: { display: false },
        tooltip: { enabled: true }
      },
      cutout: '72%'
    }
  });
}

const taskMomentumCtx = document.getElementById('taskMomentumChart');
if (taskMomentumCtx) {
  new Chart(taskMomentumCtx, {
    type: 'bar',
    data: {
      labels: ['Pending', 'In Progress', 'Completed'],
      datasets: [{
        data: [<?= (int)$pendingTasks ?>, <?= (int)$inProgressTasks ?>, <?= (int)$completedTasks ?>],
        backgroundColor: ['#f59e0b', '#2563eb', '#16a34a'],
        borderRadius: 8
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });
}

const appTrendCtx = document.getElementById('appointmentsTrendChart');
if (appTrendCtx) {
  new Chart(appTrendCtx, {
    type: 'bar',
    data: {
      labels: [<?php foreach ($monthlyAppointments as $i => $m) { echo ($i ? ',' : '') . "'" . $m['label'] . "'"; } ?>],
      datasets: [{
        data: [<?php foreach ($monthlyAppointments as $i => $m) { echo ($i ? ',' : '') . (int)$m['count']; } ?>],
        backgroundColor: '#3b82f6',
        borderRadius: 8
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });
}

const courtWorkloadCtx = document.getElementById('courtWorkloadChart');
if (courtWorkloadCtx) {
  new Chart(courtWorkloadCtx, {
    type: 'bar',
    data: {
      labels: [<?php foreach ($courtWorkload as $i => $c) { echo ($i ? ',' : '') . "'" . addslashes($c['court_name']) . "'"; } ?>],
      datasets: [{
        data: [<?php foreach ($courtWorkload as $i => $c) { echo ($i ? ',' : '') . (int)$c['total']; } ?>],
        backgroundColor: '#1d4ed8',
        borderRadius: 8
      }]
    },
    options: {
      indexAxis: 'y',
      plugins: { legend: { display: false } },
      scales: {
        x: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });
}

</script>


</body>
</html>
