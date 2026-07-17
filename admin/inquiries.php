<?php
include "../db.php";

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $exportQ = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY id DESC");
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename=inquiries_' . date('Ymd_His') . '.csv');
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Inquiries</title>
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
            font-size:18px;
        }
        .sb2{ margin-top:8px !important; }
        .sb2-2{ padding-top:22px !important; }
        .content{
            padding:28px;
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
            font-size:clamp(2.3rem,3vw,2.8rem);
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
            padding:14px 12px;
            text-align:left;
            font-size:1.05rem;
            letter-spacing:0.14em;
            text-transform:uppercase;
        }
        td{
            padding:16px 12px;
            border-bottom:1px solid var(--rule);
            color:#1f2937;
            font-size:1.25rem;
            vertical-align:middle;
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
        .doc-link{
            color:#1d4ed8;
            text-decoration:none;
            font-weight:600;
        }
        .doc-link:hover{
            text-decoration:underline;
        }
        .empty{
            padding:24px;
            color:var(--muted);
            text-align:center;
            font-size:1.05rem;
        }
        @media (max-width: 960px){
            table{min-width:591px;}
        }
        @media (max-width: 768px){
            .sb2{ margin-top:58px !important; }
            .sb2-2{ padding-top:14px !important; }
            .content{padding:18px;}
            .head-row{
                flex-direction:column;
                align-items:flex-start;
            }
            th,td{font-size:1.05rem;}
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
    <h2>Inquiries</h2>
    <a class="export-btn" href="inquiries.php?export=csv"><i class="fa fa-download"></i> Export CSV</a>
</div>

<div class="table-shell">
<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Message</th>
        <th>Document</th>
        <th>Date</th>
    </tr>

<?php
$q = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY id DESC");
if ($q && mysqli_num_rows($q) > 0) {
    while ($row = mysqli_fetch_assoc($q)) {
        $doc = trim($row['document_path'] ?? '');
        $docHref = $doc !== '' ? 'inquiry-doc.php?id=' . (int)$row['id'] : '';
?>
    <tr>
        <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>
        <td><?= htmlspecialchars($row['email'] ?? ''); ?></td>
        <td><?= htmlspecialchars($row['mobile'] ?? ''); ?></td>
        <td class="message"><?= htmlspecialchars($row['message'] ?? ''); ?></td>
        <td>
            <?php if ($docHref !== '') { ?>
                <a class="doc-link" href="<?= htmlspecialchars($docHref); ?>">View</a>
            <?php } else { ?>
                <span class="empty">None</span>
            <?php } ?>
        </td>
        <td><?= htmlspecialchars($row['created_at'] ?? ''); ?></td>
    </tr>
<?php
    }
} else {
    echo "<tr><td colspan='6' class='empty'>No inquiries found</td></tr>";
}
?>
</table>
</div>

</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
