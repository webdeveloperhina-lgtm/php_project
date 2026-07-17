<?php
include "../db.php";
include "payment_module_bootstrap.php";
ensurePaymentsTable($conn);

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = [];
if ($search !== '') {
    $searchEsc = mysqli_real_escape_string($conn, $search);
    $where[] = "(payment_id LIKE '%$searchEsc%' OR case_number LIKE '%$searchEsc%' OR client_name LIKE '%$searchEsc%')";
}
if (in_array($status, ['Paid', 'Partial', 'Pending'], true)) {
    $statusEsc = mysqli_real_escape_string($conn, $status);
    $where[] = "status = '$statusEsc'";
}

$sql = "SELECT * FROM payments";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$q = mysqli_query($conn, $sql);

$summary = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_entries,
        COALESCE(SUM(paid_amount),0) AS total_collected,
        COALESCE(SUM(due_amount),0) AS total_due
     FROM payments"
);
$sumRow = $summary ? mysqli_fetch_assoc($summary) : ['total_entries' => 0, 'total_collected' => 0, 'total_due' => 0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payments</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{
            font-family:'Segoe UI', Arial, sans-serif;
            background:#f4f6f9;
        }
        .content{
            padding:24px;
            background:#fff;
            border-radius:14px;
            border:1px solid #e2e8f0;
            box-shadow:0 12px 30px rgba(15,23,42,0.08);
            margin:24px;
        }
        .head-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:16px;
        }
        .head-row h2{margin:0;}
        .add-btn{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:#fff;
            text-decoration:none;
            padding:10px 14px;
            border-radius:10px;
            font-weight:700;
            font-size:13px;
            box-shadow:0 8px 16px rgba(37,99,235,0.30);
        }
        .cards{
            display:grid;
            grid-template-columns:repeat(3, minmax(0,1fr));
            gap:12px;
            margin-bottom:14px;
        }
        .cardx{
            border-radius:10px;
            padding:12px 14px;
            color:#fff;
            font-weight:700;
        }
        .cardx span{display:block;font-size:12px;opacity:.85;font-weight:600;}
        .cardx b{font-size:21px;line-height:1.2;}
        .c1{background:#1d4ed8;}
        .c2{background:#15803d;}
        .c3{background:#b91c1c;}
        .filter-form{
            display:grid;
            grid-template-columns:2fr 1fr auto auto;
            gap:8px;
            margin-bottom:14px;
        }
        .filter-form input,.filter-form select{
            border:1px solid #cbd5e1;
            border-radius:8px;
            padding:8px 10px;
            width:100%;
        }
        .filter-btn,.reset-btn{
            border:0;
            border-radius:8px;
            padding:8px 12px;
            font-weight:700;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .filter-btn{background:#0ea5e9;color:#fff;}
        .reset-btn{background:#e5e7eb;color:#111827;}
        .table-wrap{overflow-x:auto;border-radius:10px;}
        table{
            width:100%;
            border-collapse:collapse;
            min-width:980px;
        }
        th{
            background:linear-gradient(180deg,#334155,#1e293b);
            color:#fff;
            text-align:left;
            padding:12px;
        }
        td{
            padding:11px 10px;
            border-bottom:1px solid #e2e8f0;
            color:#1f2937;
        }
        .st{
            display:inline-block;
            padding:4px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
            color:#fff;
        }
        .paid{background:#16a34a;}
        .partial{background:#f59e0b;}
        .pending{background:#ef4444;}
        .btn{
            text-decoration:none;
            font-size:12px;
            font-weight:700;
            border-radius:6px;
            padding:6px 10px;
            color:#fff;
            background:#dc2626;
        }
        .empty{text-align:center;color:#64748b;padding:16px;}
        @media (max-width: 992px){
            .cards{grid-template-columns:1fr;}
            .filter-form{grid-template-columns:1fr;}
            .content{margin:12px;}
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
        <h2>Payments</h2>
        <a class="add-btn" href="add_payment.php">+ Add Payment</a>
    </div>

    <div class="cards">
        <div class="cardx c1"><span>Total Entries</span><b><?= (int)$sumRow['total_entries']; ?></b></div>
        <div class="cardx c2"><span>Total Collected</span><b>Rs. <?= number_format((float)$sumRow['total_collected'], 2); ?></b></div>
        <div class="cardx c3"><span>Total Due</span><b>Rs. <?= number_format((float)$sumRow['total_due'], 2); ?></b></div>
    </div>

    <form class="filter-form" method="get">
        <input type="text" name="search" placeholder="Search payment id / case no / client" value="<?= htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">All Status</option>
            <option value="Paid" <?= $status === 'Paid' ? 'selected' : ''; ?>>Paid</option>
            <option value="Partial" <?= $status === 'Partial' ? 'selected' : ''; ?>>Partial</option>
            <option value="Pending" <?= $status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
        </select>
        <button class="filter-btn" type="submit">Filter</button>
        <a class="reset-btn" href="payments.php">Reset</a>
    </form>

    <div class="table-wrap">
    <table>
        <tr>
            <th>Payment ID</th>
            <th>Case No</th>
            <th>Client</th>
            <th>Total Fee</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Date</th>
            <th>Method</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if (!$q || mysqli_num_rows($q) === 0) { ?>
        <tr><td colspan="10" class="empty">No payment records found.</td></tr>
        <?php } else { while ($row = mysqli_fetch_assoc($q)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['payment_id']); ?></td>
            <td><?= htmlspecialchars($row['case_number']); ?></td>
            <td><?= htmlspecialchars($row['client_name']); ?></td>
            <td>Rs. <?= number_format((float)$row['amount'], 2); ?></td>
            <td>Rs. <?= number_format((float)$row['paid_amount'], 2); ?></td>
            <td>Rs. <?= number_format((float)$row['due_amount'], 2); ?></td>
            <td><?= htmlspecialchars($row['payment_date']); ?></td>
            <td><?= htmlspecialchars($row['method']); ?></td>
            <td>
                <?php
                $st = $row['status'];
                $cls = $st === 'Paid' ? 'paid' : ($st === 'Partial' ? 'partial' : 'pending');
                ?>
                <span class="st <?= $cls; ?>"><?= htmlspecialchars($st); ?></span>
            </td>
            <td>
                <a class="btn" href="delete_payment.php?id=<?= (int)$row['id']; ?>" onclick="return confirm('Delete this payment record?')">Delete</a>
            </td>
        </tr>
        <?php } } ?>
    </table>
    </div>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>

