<?php
include "../db.php";

$tableExists = false;
$tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'consultation'");
if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
    $tableExists = true;
}

$columns = [];
if ($tableExists) {
    $colQ = mysqli_query($conn, "SHOW COLUMNS FROM consultation");
    if ($colQ) {
        while ($c = mysqli_fetch_assoc($colQ)) {
            $columns[] = $c['Field'];
        }
    }
}

$hasStatus = in_array('status', $columns, true);
$hasId = in_array('id', $columns, true);

if ($tableExists && isset($_GET['export']) && $_GET['export'] === 'csv') {
    $exportQ = mysqli_query($conn, "SELECT * FROM consultation ORDER BY id DESC");
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename=consultation_' . date('Ymd_His') . '.csv');
    $out = fopen('php://output', 'w');
    if ($exportQ && mysqli_num_rows($exportQ) > 0) {
        $first = mysqli_fetch_assoc($exportQ);
        fputcsv($out, array_keys($first));
        fputcsv($out, array_values($first));
        while ($row = mysqli_fetch_assoc($exportQ)) {
            fputcsv($out, array_values($row));
        }
    } else {
        fputcsv($out, ['No data']);
    }
    fclose($out);
    exit;
}

if ($tableExists && $hasStatus && $hasId && isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = trim($_GET['action']);
    if ($id > 0 && ($action === 'approve' || $action === 'reject')) {
        $newStatus = $action === 'approve' ? 'Approved' : 'Rejected';
        mysqli_query($conn, "UPDATE consultation SET status='" . mysqli_real_escape_string($conn, $newStatus) . "' WHERE id=$id");
    }
    header("Location: consultation.php");
    exit;
}

$preferred = [
    'id',
    'name',
    'email',
    'mobile',
    'appointment_date',
    'service',
    'appointment_time',
    'source',
    'message',
    'status',
    'created_at'
];

$displayColumns = [];
foreach ($preferred as $pc) {
    if (in_array($pc, $columns, true)) {
        $displayColumns[] = $pc;
    }
}
if (empty($displayColumns) && !empty($columns)) {
    $displayColumns = $columns;
}

$rows = [];
if ($tableExists && !empty($displayColumns)) {
    $selectSql = "SELECT " . implode(", ", array_map(function ($col) {
        return "`" . $col . "`";
    }, $displayColumns)) . " FROM consultation ORDER BY " . (in_array('id', $displayColumns, true) ? "id DESC" : "1 DESC");
    $dataQ = mysqli_query($conn, $selectSql);
    if ($dataQ) {
        while ($r = mysqli_fetch_assoc($dataQ)) {
            $rows[] = $r;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Consultations</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        :root{
            --ink:#111827;
            --muted:#6b7280;
            --rule:#d6dbe5;
            --card:#ffffff;
        }
        body{
            margin:0;
            background:#eef1f6;
            color:var(--ink);
            font-size:20px;
        }
        .sb2{ margin-top:8px !important; }
        .sb2-2{ padding-top:22px !important; }
        .content{
            padding:34px;
        }
        .head-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:16px;
        }
        h2{
            margin-bottom:18px;
            font-size:clamp(2.7rem,3.4vw,3.2rem);
            letter-spacing:-0.02em;
        }
        .export-btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 14px;
            border-radius:10px;
            text-decoration:none;
            background:linear-gradient(135deg,#0f172a,#1d4ed8);
            color:#fff;
            font-size:14px;
            font-weight:700;
            box-shadow:0 8px 18px rgba(29,78,216,.25);
        }
        .table-shell{
            background:var(--card);
            border:1px solid rgba(17,24,39,0.08);
            border-radius:18px;
            box-shadow:0 18px 40px rgba(17,24,39,0.08);
            max-width:100%;
            overflow-x:auto;
            overflow-y:hidden;
            -webkit-overflow-scrolling:touch;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
        }
        th{
            background:linear-gradient(180deg,#22324a 0%,#111827 100%);
            color:#f8fafc;
            padding:16px 14px;
            text-align:left;
            font-size:1.12rem;
            letter-spacing:0.14em;
            text-transform:uppercase;
        }
        td{
            padding:18px 14px;
            border-bottom:1px solid var(--rule);
            color:#1f2937;
            font-size:1.22rem;
            vertical-align:middle;
            line-height:1.45;
        }
        tbody tr:hover{
            background:#f8fafc;
        }
        .message{
            max-width:360px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .action-btns{
            display:flex;
            gap:8px;
            align-items:center;
            white-space:nowrap;
        }
        .btn-x{
            display:inline-block;
            padding:8px 12px;
            border-radius:999px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
        }
        .approve{
            background:rgba(198,161,91,0.2);
            color:#8f6a1d;
            border:1px solid rgba(198,161,91,0.55);
        }
        .reject{
            background:rgba(220,38,38,0.08);
            color:#b91c1c;
            border:1px solid rgba(220,38,38,0.35);
        }
        .empty{
            padding:24px;
            color:var(--muted);
            text-align:center;
            font-size:1.05rem;
        }
        @media (max-width: 960px){
            table{min-width:920px;}
        }
        @media (max-width: 768px){
            .sb2{ margin-top:58px !important; }
            .sb2-2{
                padding-top:14px !important;
                overflow-x: visible !important;
            }
            .content{
                padding:20px;
                overflow-x: visible;
            }
            h2{
                font-size:1.9rem;
                margin-bottom:12px;
            }
            .head-row{
                flex-direction:column;
                align-items:flex-start;
            }
            .table-shell{
                overflow-x: auto !important;
                overflow-y: hidden !important;
                -webkit-overflow-scrolling: touch;
            }
            .table-shell table{
                display: table !important;
                width: max-content !important;
                min-width: 760px !important;
                white-space: nowrap;
            }
            th,td{
                font-size:1rem;
                padding:12px 10px;
            }
            .message{
                max-width:220px;
            }
            .action-btns{
                gap:6px;
            }
            .btn-x{
                font-size:12px;
                padding:5px 9px;
            }
        }
        @media (max-width: 480px){
            .content{padding:14px;}
            .table-shell table{min-width:700px !important;}
            h2{font-size:1.35rem;}
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="content">

<div class="head-row">
    <h2>Consultation Requests</h2>
    <a class="export-btn" href="consultation.php?export=csv"><i class="fa fa-download"></i> Export CSV</a>
</div>

<?php if (!$tableExists) { ?>
    <div class="table-shell">
        <div class="empty">`consultation` table not found in database.</div>
    </div>
<?php } else { ?>
    <div class="table-shell">
    <table>
        <tr>
            <?php foreach ($displayColumns as $col) { ?>
                <th><?= htmlspecialchars(str_replace('_', ' ', strtoupper($col))); ?></th>
            <?php } ?>
            <?php if ($hasStatus && $hasId) { ?><th>Action</th><?php } ?>
        </tr>

        <?php if (!empty($rows)) { ?>
            <?php foreach ($rows as $row) { ?>
                <tr>
                    <?php foreach ($displayColumns as $col) { ?>
                        <?php $isMessage = ($col === 'message'); ?>
                        <td class="<?= $isMessage ? 'message' : ''; ?>">
                            <?= htmlspecialchars((string)($row[$col] ?? '')); ?>
                        </td>
                    <?php } ?>
                    <?php if ($hasStatus && $hasId) { ?>
                        <td>
                            <?php $st = trim((string)($row['status'] ?? '')); ?>
                            <?php if ($st === 'Pending') { ?>
                                <div class="action-btns">
                                    <a class="btn-x approve" href="consultation.php?action=approve&id=<?= (int)$row['id']; ?>">Approve</a>
                                    <a class="btn-x reject" href="consultation.php?action=reject&id=<?= (int)$row['id']; ?>">Reject</a>
                                </div>
                            <?php } else { ?>
                                <?= htmlspecialchars($st !== '' ? $st : '-'); ?>
                            <?php } ?>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="<?= (int)(count($displayColumns) + (($hasStatus && $hasId) ? 1 : 0)); ?>" class="empty">No consultation entries found</td>
            </tr>
        <?php } ?>
    </table>
    </div>
<?php } ?>

</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
