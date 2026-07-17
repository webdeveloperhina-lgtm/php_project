<?php
include "../db.php";
include "activity_logger.php";
ensureActivityLogsTable($conn);

$logs = mysqli_query($conn, "SELECT module_name, action_text, status_text, created_at FROM activity_logs ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Activity Log</title>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/font-awesome.min.css">
<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/mob.css">

<style>

body{
font-family:'Segoe UI',Arial,sans-serif;
background:#eef1f6;
}

/* Main Content Card */
.content{
margin:30px;
background:#ffffff;
border-radius:12px;
border:1px solid #e5e7eb;
padding:28px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

/* Title */
.content h2{
font-size:24px;
font-weight:700;
margin-bottom:20px;
color:#1e293b;
}

/* Table */
table{
width:100%;
border-collapse:collapse;
table-layout:fixed;
}

/* Table Header */
th{
background: #1c2f4a;
    color: #fff;
padding:12px 10px;
font-weight:600;
font-size:14px;
text-transform:uppercase;
letter-spacing:.5px;
}

/* Table Data */
td{
padding:12px 10px;
border-bottom:1px solid #e5e7eb;
font-size:14px;
color:#334155;
vertical-align:middle;
}

/* Row Hover */
tr:hover{
background:#f1f5f9;
transition:0.2s;
}

/* Status Badges */

.ok{
color:#1e3a8a;
background:#e0e7ff;
padding:5px 12px;
border-radius:999px;
font-size:12px;
font-weight:600;
display:inline-block;
border:1px solid #c7d2fe;
}

.warn{
color:#92400e;
background:#ffedd5;
padding:5px 12px;
border-radius:999px;
font-size:12px;
font-weight:600;
display:inline-block;
border:1px solid #fed7aa;
}

.bad{
color:#991b1b;
background:#fee2e2;
padding:5px 12px;
border-radius:999px;
font-size:12px;
font-weight:600;
display:inline-block;
border:1px solid #fecaca;
}

.col-date{width:170px;}
.col-module{width:120px;}
.col-action{width:auto;}
.col-status{width:110px;text-align:right;}
.status-cell{text-align:right;padding-right:6px;}

/* Empty Message */
.empty{
text-align:center;
padding:20px;
color:#64748b;
font-style:italic;
}

/* Responsive */

@media (max-width:992px){

.content{
margin:15px;
padding:20px;
}

table{
display:block;
overflow-x:auto;
white-space:nowrap;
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

<div class="content">

<h2><i class="fa fa-history"></i> Activity Log</h2>

<table>

<tr>
<th class="col-date">Date Time</th>
<th class="col-module">Module</th>
<th class="col-action">Action</th>
<th class="col-status">Status</th>
</tr>

<?php if ($logs && mysqli_num_rows($logs) > 0) { ?>

<?php while ($row = mysqli_fetch_assoc($logs)) { ?>

<?php

$status = strtolower($row['status_text']);
$cls = 'ok';

if ($status === 'updated') {
$cls = 'warn';
}
elseif ($status === 'failed' || $status === 'deleted') {
$cls = 'bad';
}

?>

<tr>

<td class="col-date"><?= htmlspecialchars($row['created_at']); ?></td>

<td class="col-module"><?= htmlspecialchars($row['module_name']); ?></td>

<td class="col-action"><?= htmlspecialchars($row['action_text']); ?></td>

<td class="status-cell"><span class="<?= $cls; ?>"><?= htmlspecialchars($row['status_text']); ?></span></td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="4" class="empty">No activity logs found.</td>
</tr>

<?php } ?>

</table>

</div>

</div>
</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
