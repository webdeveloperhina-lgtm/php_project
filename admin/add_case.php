<?php
include "../db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Case</title>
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
                radial-gradient(circle at 12% 8%, rgba(22,163,74,0.10), transparent 30%),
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
            background:linear-gradient(135deg,#16a34a,#15803d);
            color:#fff;
            box-shadow:0 8px 16px rgba(22,163,74,0.25);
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
    <h2>Add New Case</h2>
    <form action="save_case.php" method="post">
        <div class="grid">
            <div>
                <label>Case Number</label>
                <input type="text" name="case_number" required>
            </div>
            <div>
                <label>Client Name</label>
                <input type="text" name="client_name" required>
            </div>
            <div>
                <label>Client Email</label>
                <input type="email" name="client_email" required>
            </div>
            <div>
                <label>Case Title</label>
                <input type="text" name="case_title" required>
            </div>
            <div>
                <label>Court Name</label>
                <input type="text" name="court_name" required>
            </div>
            <div>
                <label>Next Hearing</label>
                <input type="date" name="next_hearing" required>
            </div>
            <div class="full">
                <label>Status</label>
                <select name="status" required>
                    <option value="Running">Running</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-save" type="submit">Save Case</button>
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

