<?php
include "../db.php";
include "case_module_bootstrap.php";
ensureCaseModuleTables($conn);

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

$hearingResult = mysqli_query($conn, "SELECT * FROM case_hearings WHERE case_id = $id ORDER BY hearing_date DESC, id DESC");
$documentResult = mysqli_query($conn, "SELECT * FROM case_documents WHERE case_id = $id ORDER BY uploaded_at DESC, id DESC");

$msg = $_GET['msg'] ?? '';
$flash = '';
if ($msg === 'doc_uploaded') $flash = 'Document uploaded successfully.';
if ($msg === 'doc_deleted') $flash = 'Document deleted successfully.';
if ($msg === 'invalid_type') $flash = 'Only PDF, JPG, JPEG, PNG files are allowed.';
if ($msg === 'file_large') $flash = 'File too large. Max allowed size is 5MB.';
if ($msg === 'upload_fail') $flash = 'Document upload failed. Please try again.';
if ($msg === 'nodoc') $flash = 'Please choose a document to upload.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Case</title>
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
                radial-gradient(circle at 10% 8%, rgba(14,165,233,0.09), transparent 30%),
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
        .item{
            margin-bottom:12px;
            padding:12px 14px;
            border:1px solid #e2e8f0;
            background:#f8fafc;
            border-radius:8px;
        }
        .label{display:block;font-size:12px;color:#64748b;margin-bottom:4px;text-transform:uppercase;letter-spacing:.4px;font-weight:700;}
        .value{font-size:16px;color:#0f172a;font-weight:600;}
        .btn{
            display:inline-block;
            margin-top:8px;
            padding:10px 14px;
            background:#334155;
            color:#fff;
            text-decoration:none;
            border-radius:8px;
            font-weight:700;
        }
        .btn:hover{background:#1e293b;}
        .section-title{
            margin: 22px 0 10px;
            font-size: 20px;
            color: #0f172a;
        }
        .mini-form{
            border:1px solid #e2e8f0;
            border-radius:10px;
            padding:14px;
            background:#f8fafc;
            margin-bottom:16px;
        }
        .mini-grid{
            display:grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap:10px;
        }
        .mini-grid textarea{
            grid-column:1/-1;
            min-height:90px;
            resize:vertical;
        }
        .mini-grid input,.mini-grid textarea{
            width:100%;
            padding:10px 12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
        }
        .btn-sm{
            margin-top:10px;
            border:0;
            padding:9px 12px;
            border-radius:8px;
            font-weight:700;
            color:#fff;
            cursor:pointer;
            background:#2563eb;
        }
        .timeline-item{
            border-left:3px solid #2563eb;
            background:#f8fafc;
            padding:10px 12px;
            margin-bottom:10px;
            border-radius:6px;
        }
        .timeline-date{
            font-size:13px;
            color:#475569;
            font-weight:700;
        }
        .timeline-text{
            margin-top:5px;
            color:#0f172a;
        }
        .doc-list a{
            display:block;
            padding:10px 12px;
            border:1px solid #e2e8f0;
            border-radius:8px;
            margin-bottom:8px;
            color:#1d4ed8;
            text-decoration:none;
            background:#fff;
        }
        .doc-list a:hover{background:#eff6ff;}
        .muted{
            color:#64748b;
            font-size:13px;
        }
        .flash{
            margin: 0 0 14px;
            padding:10px 12px;
            border-radius:8px;
            border:1px solid #cfe8ff;
            background:#eef6ff;
            color:#0b4a8a;
            font-size:13px;
            font-weight:600;
        }
        .doc-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
        }
        .doc-del{
            padding:6px 10px;
            border-radius:7px;
            background:#ef4444;
            color:#fff !important;
            font-size:12px;
            text-decoration:none !important;
            white-space:nowrap;
        }
        .doc-del:hover{background:#dc2626;}
        @media(max-width:768px){
            .mini-grid{grid-template-columns:1fr;}
            .doc-row{flex-direction:column;align-items:flex-start;}
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="wrap">
    <?php if ($flash !== '') { ?><div class="flash"><?= htmlspecialchars($flash); ?></div><?php } ?>
    <h2>Case Details</h2>
    <div class="item"><span class="label">Case Number</span><span class="value"><?= htmlspecialchars($row['case_number']); ?></span></div>
    <div class="item"><span class="label">Client Name</span><span class="value"><?= htmlspecialchars($row['client_name']); ?></span></div>
    <div class="item"><span class="label">Client Email</span><span class="value"><?= htmlspecialchars($row['client_email']); ?></span></div>
    <div class="item"><span class="label">Case Title</span><span class="value"><?= htmlspecialchars($row['case_title']); ?></span></div>
    <div class="item"><span class="label">Court Name</span><span class="value"><?= htmlspecialchars($row['court_name']); ?></span></div>
    <div class="item"><span class="label">Next Hearing</span><span class="value"><?= htmlspecialchars($row['next_hearing']); ?></span></div>
    <div class="item"><span class="label">Status</span><span class="value"><?= htmlspecialchars($row['status']); ?></span></div>

    <h3 class="section-title">Add Hearing Update</h3>
    <form class="mini-form" action="save_case_hearing.php" method="post">
        <input type="hidden" name="case_id" value="<?= (int)$row['id']; ?>">
        <div class="mini-grid">
            <input type="date" name="hearing_date" required>
            <input type="date" name="next_date" placeholder="Next date">
            <input type="text" name="remarks" placeholder="Short hearing remark">
        </div>
        <button class="btn-sm" type="submit">Save Hearing</button>
    </form>

    <h3 class="section-title">Hearing Timeline</h3>
    <?php if ($hearingResult && mysqli_num_rows($hearingResult) > 0) { ?>
        <?php while($h = mysqli_fetch_assoc($hearingResult)) { ?>
            <div class="timeline-item">
                <div class="timeline-date">Hearing: <?= htmlspecialchars($h['hearing_date']); ?><?php if(!empty($h['next_date'])) { ?> | Next: <?= htmlspecialchars($h['next_date']); ?><?php } ?></div>
                <div class="timeline-text"><?= htmlspecialchars($h['remarks'] ?: 'No remarks'); ?></div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p class="muted">No hearing updates yet.</p>
    <?php } ?>

    <h3 class="section-title">Upload Case Document</h3>
    <form class="mini-form" action="upload_case_document.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="case_id" value="<?= (int)$row['id']; ?>">
        <div class="mini-grid">
            <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>
        <button class="btn-sm" type="submit">Upload Document</button>
    </form>

    <h3 class="section-title">Documents</h3>
    <div class="doc-list">
    <?php if ($documentResult && mysqli_num_rows($documentResult) > 0) { ?>
        <?php while($d = mysqli_fetch_assoc($documentResult)) { ?>
            <div class="doc-row">
                <a href="<?= htmlspecialchars($d['file_path']); ?>" target="_blank">
                    <?= htmlspecialchars($d['file_name']); ?> <span class="muted">(<?= htmlspecialchars($d['uploaded_at']); ?>)</span>
                </a>
                <a class="doc-del" href="delete_case_document.php?doc_id=<?= (int)$d['id']; ?>&case_id=<?= (int)$row['id']; ?>" onclick="return confirm('Delete this document?')">Delete</a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p class="muted">No documents uploaded yet.</p>
    <?php } ?>
    </div>

    <a class="btn" href="cases.php">Back to Cases</a>
</div>
</div>
</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>

