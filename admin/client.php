<?php
include "../db.php";
?>

<?php

$approvedClients = [];
$weekAgo = date('Y-m-d', strtotime('-7 days'));

/* Approved appointments */
$appointmentQ = mysqli_query($conn, "SELECT name, email, mobile, appointment_date, message, status FROM appointments WHERE status='Approved'");
if ($appointmentQ) {
    while ($row = mysqli_fetch_assoc($appointmentQ)) {
        $dateValue = trim((string)($row['appointment_date'] ?? ''));
        $approvedClients[] = [
            'entry_type' => 'Appointment',
            'name' => $row['name'] ?? '',
            'email' => $row['email'] ?? '',
            'mobile' => $row['mobile'] ?? '',
            'entry_date' => $dateValue,
            'message' => $row['message'] ?? '',
            'status' => $row['status'] ?? 'Approved',
            'sort_time' => $dateValue !== '' ? strtotime($dateValue) : 0
        ];
    }
}

/* Approved consultations */
$consultTableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'consultation'");
if ($consultTableCheck && mysqli_num_rows($consultTableCheck) > 0) {
    $consultCols = [];
    $consultColsQ = mysqli_query($conn, "SHOW COLUMNS FROM consultation");
    if ($consultColsQ) {
        while ($c = mysqli_fetch_assoc($consultColsQ)) {
            $consultCols[] = $c['Field'];
        }
    }

    if (in_array('status', $consultCols, true)) {
        $dateExpr = "'' AS entry_date";
        if (in_array('appointment_date', $consultCols, true)) {
            $dateExpr = "appointment_date AS entry_date";
        } elseif (in_array('created_at', $consultCols, true)) {
            $dateExpr = "DATE(created_at) AS entry_date";
        }

        $messageExpr = in_array('message', $consultCols, true) ? "message" : "''";
        $emailExpr = in_array('email', $consultCols, true) ? "email" : "''";
        $mobileExpr = in_array('mobile', $consultCols, true) ? "mobile" : "''";

        $consultQ = mysqli_query(
            $conn,
            "SELECT name, $emailExpr AS email, $mobileExpr AS mobile, $dateExpr, $messageExpr AS message, status
             FROM consultation
             WHERE status='Approved'"
        );

        if ($consultQ) {
            while ($row = mysqli_fetch_assoc($consultQ)) {
                $dateValue = trim((string)($row['entry_date'] ?? ''));
                $approvedClients[] = [
                    'entry_type' => 'Consultation',
                    'name' => $row['name'] ?? '',
                    'email' => $row['email'] ?? '',
                    'mobile' => $row['mobile'] ?? '',
                    'entry_date' => $dateValue,
                    'message' => $row['message'] ?? '',
                    'status' => $row['status'] ?? 'Approved',
                    'sort_time' => $dateValue !== '' ? strtotime($dateValue) : 0
                ];
            }
        }
    }
}

usort($approvedClients, function ($a, $b) {
    return ($b['sort_time'] <=> $a['sort_time']);
});

$statsTotal = count($approvedClients);
$statsWeek = 0;
foreach ($approvedClients as $row) {
    if (!empty($row['entry_date']) && $row['entry_date'] >= $weekAgo) {
        $statsWeek++;
    }
}
$latestClient = $statsTotal > 0 ? ['name' => $approvedClients[0]['name'], 'appointment_date' => $approvedClients[0]['entry_date']] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Approved Clients</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        :root {
            --card: #ffffff;
            --border: #d3d9e3;
            --bg: #eef1f6;
            --ink: #111827;
            --muted: #5f6b7c;
            --accent: #caa24f;
            --accent-dark: #8f6a1d;
            font-family: "Source Serif 4", "Playfair Display", "Georgia", serif;
        }

        body {
            margin: 0;
            background:
                radial-gradient(1200px 600px at 70% -10%, rgba(202, 162, 79, 0.12), transparent 60%),
                linear-gradient(180deg, #f5f7fb 0%, #eef2f7 45%, #f8fafc 100%);
            color: var(--ink);
            font-size: 16.5px;
        }

        .client-page {
            padding: 40px 36px 48px;
        }

        .client-panel {
            background: var(--card);
            border: 1px solid rgba(17, 24, 39, 0.08);
            border-radius: 28px;
            padding: 36px 40px 40px;
            box-shadow: 0 30px 70px rgba(17, 24, 39, 0.08);
        }

        .hero {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            align-items: flex-end;
            margin-bottom: 28px;
        }

        .hero h2 {
            font-size: clamp(2.4rem, 3vw, 3rem);
            margin: 0;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .hero span {
            display: inline-flex;
            font-size: 0.8rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .hero p {
            margin: 6px 0 0;
            font-size: 1.05rem;
            color: rgba(17, 24, 39, 0.7);
            max-width: 420px;
        }

        .hero-meta {
            text-align: right;
        }

        .stats-grid {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .stat-card {
           background: linear-gradient(140deg, #ffffff 0%, #302e2a 100%);
    border: 1px solid #2c406c;
            border-radius: 22px;
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.08);
        }

        .stat-card h3 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: #1f2937;
        }

        .stat-value {
            font-size: 2.6rem;
            font-weight: 700;
            color: #111827;
        }

        .stat-sm {
            font-size: 0.9rem;
            color: var(--muted);
            margin: 0;
        }

        .table-wrap {
            margin-top: 36px;
            overflow-x: auto;
            border-radius: 18px;
            box-shadow: 0 18px 36px rgba(17, 24, 39, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 960px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
        }

        thead th {
            position: sticky;
            top: 0;
            background: linear-gradient(180deg, #1d2c44 0%, #111827 100%);
            padding: 14px 12px;
            border-bottom: 1px solid rgba(17, 24, 39, 0.2);
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-size: 1.05rem;
            color: #f8fafc;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        td {
            padding: 18px 12px;
            border-bottom: 1px solid rgba(17, 24, 39, 0.08);
            color: #111827;
            font-size: 1.25rem;
            vertical-align: middle;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 1.05rem;
            background: #d3dae9;
            color: #143652;
            border: 1px solid #121c30;
            font-weight: 600;
        }

        .message {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: rgba(17, 24, 39, 0.72);
        }

        .empty {
            text-align: center;
            padding: 24px;
            color: var(--muted);
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .client-page {
                padding: 16px;
            }
            .hero {
                flex-direction: column;
                align-items: flex-start;
            }
            .hero-meta {
                text-align: left;
            }
            .client-panel {
                padding: 20px;
                border-radius: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .stat-card {
                padding: 16px 18px;
            }
            .stat-value {
                font-size: 2rem;
            }
            .table-wrap {
                margin-top: 24px;
            }
            table {
                min-width: 800px;
            }
            thead th, td {
                font-size: 1.05rem;
            }
        }
    </style>
</head>

<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="client-page">
    <div class="client-panel">
        <div class="hero">
            <div>
                <span>Client success</span>
                <h2>Approved Clients</h2>
                <p>Handpicked bookings that have been confirmed and moved into active service.</p>
            </div>
            <div class="hero-meta">
                <p class="stat-sm">Last updated <?= htmlspecialchars(date('F j, Y')); ?></p>
                <?php if($latestClient){ ?>
                    <p class="stat-sm">Latest: <?= htmlspecialchars($latestClient['name']); ?> on <?= htmlspecialchars($latestClient['appointment_date']); ?></p>
                <?php } ?>
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <h3>Total Approved</h3>
                <div class="stat-value"><?= $statsTotal; ?></div>
                <span class="stat-sm">All-time approvals</span>
            </article>
            <article class="stat-card">
                <h3>Past 7 days</h3>
                <div class="stat-value"><?= $statsWeek; ?></div>
                <span class="stat-sm">Recent confirmations</span>
            </article>
            <article class="stat-card">
                <h3>Average Pace</h3>
                <div class="stat-value">~2 days</div>
                <span class="stat-sm">Typical confirmation window</span>
            </article>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Date</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if(!empty($approvedClients)){
                    foreach($approvedClients as $row){
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['entry_type']); ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['mobile']); ?></td>
                        <td><?= htmlspecialchars($row['entry_date']); ?></td>
                        <td class="message"><?= htmlspecialchars($row['message']); ?></td>
                        <td><span class="status-pill"><?= htmlspecialchars($row['status']); ?></span></td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='empty'>No Approved Clients Found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
