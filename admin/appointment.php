<?php
include "../db.php";

/* ======================
   APPROVE / REJECT LOGIC
   ====================== */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $action = trim($_GET['action']);

    if($id > 0 && $action == 'approve'){
        mysqli_query($conn,"UPDATE appointments SET status='Approved' WHERE id=$id");
    }
    elseif($id > 0 && $action == 'reject'){
        mysqli_query($conn,"UPDATE appointments SET status='Rejected' WHERE id=$id");
    }

    header("Location: appointment.php");
    exit;
}

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $exportQ = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC");
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename=appointments_' . date('Ymd_His') . '.csv');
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
    <title>Appointments</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">

<style>
:root {
    --paper: #ffffff;
    --bg: #eef1f6;
    --ink: #121826;
    --muted: #5b6474;
    --rule: #d6dbe5;
    --navy: #1b2a3f;
    --gold: #c6a15b;
    --gold-dark: #8f6a1d;
    font-family: "Source Serif 4", "Playfair Display", "Georgia", serif;
}

body{
    margin: 0;
    background:
        radial-gradient(900px 420px at 70% -10%, rgba(198, 161, 91, 0.12), transparent 60%),
        linear-gradient(180deg, #f6f8fc 0%, #eef2f7 45%, #f9fbff 100%);
    color: var(--ink);
    font-size: 20px;
}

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
    margin-bottom:8px;
    font-size: clamp(2.6rem, 3.2vw, 3.2rem);
    letter-spacing: -0.03em;
    color: var(--ink);
    position: relative;
    display: inline-flex;
    align-items: center;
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

h2::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: -8px;
    width: 120px;
    height: 3px;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--gold), rgba(198, 161, 91, 0.0));
}

.table-shell{
    background: var(--paper);
    border: 1px solid rgba(18, 24, 38, 0.08);
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(18, 24, 38, 0.08);
    overflow: hidden;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}

th{
    background: linear-gradient(180deg, #22324a 0%, #111827 100%);
    color:#f8fafc;
    padding:14px 12px;
    text-align:left;
    font-size: 1.05rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

td{
    padding:16px 12px;
    border-bottom:1px solid var(--rule);
    color: #1f2937;
    font-size: 1.25rem;
}

tbody tr:hover{
    background:#f8fafc;
}

/* ACTION COLUMN FIX */
th:last-child,
td:last-child{
    width:240px;
    white-space:nowrap;
}

.action-btns{
    display:flex;
    gap:8px;
    flex-wrap: nowrap;
    align-items:center;
}

.btn{
    padding:7px 12px;
    text-decoration:none;
    color:#111827;
    border-radius:999px;
    font-size:16px;
    font-weight: 600;
    border: 1px solid rgba(18, 24, 38, 0.15);
    background: #fffaf0;
}

.approve{
    background: rgba(198, 161, 91, 0.2);
    color: var(--gold-dark);
    border-color: rgba(198, 161, 91, 0.55);
}

.reject{
    background: rgba(220, 38, 38, 0.08);
    color: #b91c1c;
    border-color: rgba(220, 38, 38, 0.35);
}

.no-action{
    color: var(--muted);
    font-size: 1.15rem;
}

@media (max-width: 768px){
    .content{
        padding:18px;
    }
    .head-row{
        flex-direction:column;
        align-items:flex-start;
    }
    th, td{
        font-size: 1.05rem;
    }
    .action-btns{
        flex-direction: row;
        align-items: center;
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

<div class="head-row">
    <h2>Appointments List</h2>
    <a class="export-btn" href="appointment.php?export=csv"><i class="fa fa-download"></i> Export CSV</a>
</div>

<div class="table-shell">
<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Message</th>
<th>Action</th>
</tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM appointments ORDER BY id DESC");
while($row = mysqli_fetch_assoc($q)){
?>

<tr>

<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['mobile']; ?></td>
<td><?= $row['message']; ?></td>

<td>

<?php if($row['status'] == 'Pending'){ ?>

<div class="action-btns">

<a class="btn approve" href="appointment.php?action=approve&id=<?= $row['id']; ?>">
Approve
</a>

<a class="btn reject" href="appointment.php?action=reject&id=<?= $row['id']; ?>">
Reject
</a>

</div>

<?php } else { ?>

<span class="no-action"><?= $row['status']; ?></span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>
</div>

</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
