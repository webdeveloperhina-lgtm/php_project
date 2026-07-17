<?php
include "../db.php";

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$date_from = trim($_GET['date_from'] ?? '');
$date_to = trim($_GET['date_to'] ?? '');

$where = [];
if ($search !== '') {
    $searchEsc = mysqli_real_escape_string($conn, $search);
    $where[] = "(case_number LIKE '%$searchEsc%' OR client_name LIKE '%$searchEsc%' OR case_title LIKE '%$searchEsc%' OR court_name LIKE '%$searchEsc%')";
}
if ($status === 'Running' || $status === 'Closed') {
    $statusEsc = mysqli_real_escape_string($conn, $status);
    $where[] = "status = '$statusEsc'";
}
if ($date_from !== '') {
    $dateFromEsc = mysqli_real_escape_string($conn, $date_from);
    $where[] = "next_hearing >= '$dateFromEsc'";
}
if ($date_to !== '') {
    $dateToEsc = mysqli_real_escape_string($conn, $date_to);
    $where[] = "next_hearing <= '$dateToEsc'";
}

$sql = "SELECT * FROM cases";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$q = mysqli_query($conn, $sql);
$cases = [];
if($q){
    $cases = mysqli_fetch_all($q, MYSQLI_ASSOC);
}
$total_cases = count($cases);
$past_week = 0;
$week_ago = (new DateTime())->modify('-7 days');
$today = new DateTime();
foreach($cases as $row){
    if(!empty($row['next_hearing'])){
        $rowDate = DateTime::createFromFormat('Y-m-d', $row['next_hearing']);
        if($rowDate && $rowDate >= $week_ago && $rowDate <= $today){
            $past_week++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cases</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">

    <style>
        body{
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: #edf1f7;
            min-height: 100vh;
            color: #1f2a37;
        }

        .content{
            padding: 32px;
            background: linear-gradient(180deg, #ffffff, #f3f6fb);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(15,23,42,0.15), inset 0 1px 0 rgba(255,255,255,0.5);
            border: 1px solid rgba(148,163,184,0.4);
            margin: 32px;
        }

        .head-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:24px;
            gap:10px;
        }

        .header-copy{
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
            gap:16px;
        }

        .page-title{
            margin:0;
            font-size: clamp(1.9rem, 2.4vw, 2.3rem);
            letter-spacing: -0.4px;
            color: #0f172a;
        }

        .subtitle{
            margin:0;
            font-size:0.9rem;
            color:#475569;
            letter-spacing:0.08rem;
            text-transform:uppercase;
        }

        .meta{
            text-align:right;
            color:#475569;
            font-size:0.95rem;
        }

        .meta span{
            display:block;
            font-weight:600;
        }

        .stat-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));
            gap:16px;
            margin:26px 0 30px;
        }

        .stat-card{
            background:#fff;
            border-radius:18px;
            padding:18px 22px;
            border:1px solid rgba(15,23,42,0.08);
            box-shadow:0 14px 25px rgba(15,23,42,0.08);
        }

        .stat-label{
            margin:0;
            font-size:0.8rem;
            color:#475569;
            letter-spacing:0.15rem;
            text-transform:uppercase;
        }

        .stat-value{
            margin:8px 0;
            font-size:2rem;
            font-weight:700;
            color:#0f172a;
        }

        .stat-tag{
            font-size:0.75rem;
            color:#64748b;
        }

        .meta small{
            display:block;
            font-size:0.85rem;
            color:#94a3b8;
        }

        .add-btn{
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color:#fff;
            text-decoration:none;
            padding:14px 18px;
            border-radius:14px;
            font-size:14px;
            font-weight:700;
            box-shadow:0 12px 24px rgba(37,99,235,0.35);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .add-btn:hover{
            transform:translateY(-1px);
            box-shadow:0 18px 30px rgba(37,99,235,0.35);
        }

        .table-wrap{
            background: rgba(255,255,255,0.9);
            border-radius: 22px;
            padding: 10px;
            border: 1px solid rgba(15,23,42,0.1);
            box-shadow: 0 10px 24px rgba(15,23,42,0.08);
            backdrop-filter: blur(6px);
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: transparent;
            table-layout: auto;
            min-width: 940px;
        }

        th{
            background: linear-gradient(180deg, #0b1524, #172a45);
            color: #fff;
            padding: 18px 16px;
            text-transform: uppercase;
            font-size: 1.05rem;
            letter-spacing: 0.18rem;
        }

        td{
            padding: 18px 16px;
            border-bottom: 1px solid rgba(15,23,42,0.08);
            font-size: 1.25rem;
            color:#1f2a37;
            vertical-align:middle;
        }

        tr{
            transition: background .2s ease, transform .2s ease;
        }

        tr:hover{
            background: rgba(37,99,235,0.07);
            transform: translateY(-1px);
        }

        .status-running,
        .status-closed{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding: 6px 18px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight:700;
            color:#fff;
            text-transform: capitalize;
            box-shadow: 0 8px 18px rgba(9,11,31,0.25);
        }

        .status-running{
            background: linear-gradient(135deg, #16a34a, #22c55e);
        }

        .status-closed{
            background: linear-gradient(135deg, #c026d3, #ea580c);
        }

        .btn{
            background: #0ea5e9;
            color: #fff;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight:600;
        }

        .btn-del{
            background:#dc2626;
        }

        .btn-edit{
            background:#15803d;
        }

        .btn-edit:hover{
            background:#116c2d;
        }

        .btn-del:hover{
            background:#b91c1c;
        }

        td:last-child{
            white-space:nowrap;
        }

        td:nth-child(6){
            white-space:nowrap;
        }

        .action-wrap{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:nowrap;
        }

        .empty{
            text-align:center;
            color:#475569;
            padding:24px 10px;
            font-size:1rem;
        }

        .filter-form{
            display:grid;
            grid-template-columns:2fr 1fr 1fr 1fr auto auto;
            gap:12px;
            margin:10px 0 28px;
        }
        .filter-form input,
        .filter-form select{
            width:100%;
            border:1px solid rgba(15,23,42,0.1);
            border-radius:12px;
            padding:12px 16px;
            font-size:14px;
            background:#fff;
            box-shadow: inset 0 8px 16px rgba(15,23,42,0.06);
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .filter-form input:focus,
        .filter-form select:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
        }
        .filter-btn{
            border:0;
            border-radius:12px;
            padding:10px 16px;
            font-size:14px;
            font-weight:700;
            color:#fff;
            cursor:pointer;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            box-shadow:0 12px 20px rgba(37,99,235,0.35);
        }
        .reset-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border-radius:12px;
            padding:10px 16px;
            font-size:14px;
            font-weight:700;
            text-decoration:none;
            color:#0f172a;
            border:1px solid rgba(15,23,42,0.1);
            background:#fff;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        }

        @media (max-width: 960px){
            .content{margin:20px;padding:24px;}
            table{min-width:700px;}
            th,td{font-size:1.05rem;padding:14px 10px;}
            .add-btn{padding:12px 16px; font-size:13px;}
            .filter-form{grid-template-columns:1fr; gap:10px;}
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
        <div class="header-copy">
            <div>
                <p class="subtitle">Case Management</p>
                <h2 class="page-title">Cases List</h2>
            </div>
        <div class="meta">
                <span>Last updated <?= date('F j, Y'); ?></span>
                <small>Latest: <?= htmlspecialchars($cases[0]['client_name'] ?? '—'); ?></small>
            </div>
        </div>
        <a class="add-btn" href="add_case.php">+ Add Case</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Total Cases</p>
            <p class="stat-value"><?= $total_cases; ?></p>
            <span class="stat-tag">All registered cases</span>
        </div>
        <div class="stat-card">
            <p class="stat-label">Past 7 days</p>
            <p class="stat-value"><?= $past_week; ?></p>
            <span class="stat-tag">Recent hearing activity</span>
        </div>
        <div class="stat-card">
            <p class="stat-label">Latest Hearing</p>
            <p class="stat-value"><?= htmlspecialchars($cases[0]['next_hearing'] ?? '—'); ?></p>
            <span class="stat-tag"><?= htmlspecialchars($cases[0]['client_name'] ?? '—'); ?></span>
        </div>
    </div>

    <form class="filter-form" method="get">
        <input type="text" name="search" placeholder="Search case no / client / title / court" value="<?= htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">All Status</option>
            <option value="Running" <?= $status === 'Running' ? 'selected' : ''; ?>>Running</option>
            <option value="Closed" <?= $status === 'Closed' ? 'selected' : ''; ?>>Closed</option>
        </select>
        <input type="date" name="date_from" value="<?= htmlspecialchars($date_from); ?>">
        <input type="date" name="date_to" value="<?= htmlspecialchars($date_to); ?>">
        <button class="filter-btn" type="submit">Filter</button>
        <a class="reset-btn" href="cases.php">Reset</a>
    </form>

    <div class="table-wrap">
    <table>
        <tr>
            <th>Case No</th>
            <th>Client</th>
            <th>Case Title</th>
            <th>Court</th>
            <th>Next Hearing</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        if($total_cases === 0){
        ?>
        <tr>
            <td colspan="7" class="empty">No cases found</td>
        </tr>
        <?php
        } else foreach($cases as $row){
        ?>
        <tr>
            <td><?= htmlspecialchars($row['case_number']); ?></td>
            <td><?= htmlspecialchars($row['client_name']); ?></td>
            <td><?= htmlspecialchars($row['case_title']); ?></td>
            <td><?= htmlspecialchars($row['court_name']); ?></td>
            <td><?= htmlspecialchars($row['next_hearing']); ?></td>
            <td>
                <?php if($row['status'] == 'Running'){ ?>
                    <span class="status-running">Running</span>
                <?php } else { ?>
                    <span class="status-closed">Closed</span>
                <?php } ?>
            </td>
            <td>
                <div class="action-wrap">
                    <a href="view_case.php?id=<?= (int)$row['id']; ?>" class="btn">View</a>
                    <a href="edit_case.php?id=<?= (int)$row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_case.php?id=<?= (int)$row['id']; ?>" class="btn btn-del" onclick="return confirm('Delete this case?')">Delete</a>
                </div>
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
