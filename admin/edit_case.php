<?php
include "../db.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: cases.php");
    exit;
}

$q = mysqli_query($conn, "SELECT * FROM cases WHERE id = $id LIMIT 1");
$row = $q ? mysqli_fetch_assoc($q) : null;
if (!$row) {
    header("Location: cases.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Case</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{
            font-family:'Segoe UI',Arial,sans-serif;
            background:
                radial-gradient(circle at 12% 8%, rgba(37,99,235,0.10), transparent 30%),
                #f4f6f9;
        }
        .wrap{
            max-width:820px;
            margin:30px auto;
            background:#fff;
            padding:26px;
            border-radius:14px;
            box-shadow:0 14px 30px rgba(15,23,42,0.08);
            border:1px solid #e2e8f0;
        }
        h2{
            margin-top:0;
            margin-bottom:18px;
            color:#1e293b;
            font-size:28px;
        }
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
        .full{grid-column:1/-1;}
        label{font-size:13px;color:#475569;font-weight:700;display:block;margin-bottom:7px;}
        input,select{
            width:100%;
            padding:11px 12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            transition:border-color .2s ease, box-shadow .2s ease;
        }
        input:focus,select:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 3px rgba(37,99,235,0.14);
        }
        .actions{margin-top:16px;display:flex;gap:10px;}
        .btn{
            padding:11px 16px;
            border-radius:8px;
            text-decoration:none;
            border:0;
            cursor:pointer;
            font-weight:700;
            font-size:13px;
        }
        .btn-save{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:#fff;
            box-shadow:0 8px 16px rgba(37,99,235,0.25);
        }
        .btn-back{background:#334155;color:#fff;}
        .btn:hover{filter:brightness(1.03);}
        @media(max-width:768px){.grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="wrap">
    <h2>Edit Case</h2>
    <form action="update_case.php" method="post">
        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
        <div class="grid">
            <div>
                <label>Case Number</label>
                <input type="text" name="case_number" value="<?= htmlspecialchars($row['case_number']); ?>" required>
            </div>
            <div>
                <label>Client Name</label>
                <input type="text" name="client_name" value="<?= htmlspecialchars($row['client_name']); ?>" required>
            </div>
            <div>
                <label>Client Email</label>
                <input type="email" name="client_email" value="<?= htmlspecialchars($row['client_email']); ?>" required>
            </div>
            <div>
                <label>Case Title</label>
                <input type="text" name="case_title" value="<?= htmlspecialchars($row['case_title']); ?>" required>
            </div>
            <div>
                <label>Court Name</label>
                <input type="text" name="court_name" value="<?= htmlspecialchars($row['court_name']); ?>" required>
            </div>
            <div>
                <label>Next Hearing</label>
                <input type="date" name="next_hearing" value="<?= htmlspecialchars($row['next_hearing']); ?>" required>
            </div>
            <div class="full">
                <label>Status</label>
                <select name="status" required>
                    <option value="Running" <?= $row['status'] === 'Running' ? 'selected' : ''; ?>>Running</option>
                    <option value="Closed" <?= $row['status'] === 'Closed' ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-save" type="submit">Update Case</button>
            <a class="btn btn-back" href="cases.php">Back</a>
        </div>
    </form>
</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>

