<?php
include "db.php";
include "admin/case_module_bootstrap.php";
ensureCaseModuleTables($conn);

$case = null;
$hearings = null;
$docs = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $case_number = mysqli_real_escape_string($conn, trim($_POST['case_number'] ?? ''));
    $client_email = mysqli_real_escape_string($conn, trim($_POST['client_email'] ?? ''));

    if ($case_number === '' || $client_email === '') {
        $error = 'Please enter case number and email.';
    } else {
        $q = mysqli_query($conn, "SELECT * FROM cases WHERE case_number='$case_number' AND client_email='$client_email' LIMIT 1");
        $case = $q ? mysqli_fetch_assoc($q) : null;
        if ($case) {
            $id = (int) $case['id'];
            $hearings = mysqli_query($conn, "SELECT * FROM case_hearings WHERE case_id=$id ORDER BY hearing_date DESC, id DESC");
            $docs = mysqli_query($conn, "SELECT * FROM case_documents WHERE case_id=$id ORDER BY uploaded_at DESC, id DESC");
        } else {
            $error = 'No case found with given details.';
        }
    }
}
?>

<?php include "header.php"; ?>

<style>
    .case-track-hero{
        position: relative;
        background: url('images/slider/h2-sl1.jpg') center center / cover no-repeat;
    }
    .case-track-hero:before{
        content:"";
        position:absolute;
        inset:0;
        background: rgba(15,23,42,0.55);
    }
    .case-track-hero .breadcrumbs-inner{
        position: relative;
        z-index: 1;
    }
    .case-track-section {
        color: #0f172a;
        background:
            radial-gradient(circle at 10% 8%, rgba(37,99,235,0.10), transparent 28%),
            radial-gradient(circle at 92% 6%, rgba(2,132,199,0.10), transparent 26%),
            #edf2f7;
        padding: 65px 0 60px;
    }
    .case-track-section .wrap{max-width:1080px;margin:0 auto;padding:0 14px;}
    .case-track-section .card{
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:16px;
        box-shadow:0 16px 40px rgba(15,23,42,0.10);
        padding:24px;
    }
    .case-track-section h1{
        margin:0 0 6px;
        font-size:40px;
        line-height:1.15;
        letter-spacing:.2px;
        color:#0b1f3a;
    }
    .case-track-section .sub{margin:0 0 18px;color:#475569;font-size:14px;}
    .case-track-section .form-grid{display:grid;grid-template-columns:1fr 1fr auto;gap:10px;}
    .case-track-section input{
        padding:12px 13px;
        border:1px solid #cbd5e1;
        border-radius:10px;
        font-size:14px;
        transition:border-color .2s ease, box-shadow .2s ease;
        background:#fff;
    }
    .case-track-section input:focus{
        outline:none;
        border-color:#2563eb;
        box-shadow:0 0 0 3px rgba(37,99,235,.14);
    }
    .case-track-section button{
        padding:12px 20px;
        border:0;
        border-radius:10px;
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
        color:#fff;
        font-weight:700;
        letter-spacing:.2px;
        cursor:pointer;
        box-shadow:0 8px 16px rgba(37,99,235,.25);
    }
    .case-track-section .error{
        margin-top:12px;
        color:#b91c1c;
        font-weight:600;
        background:#fee2e2;
        border:1px solid #fecaca;
        border-radius:10px;
        padding:10px 12px;
    }
    .case-track-section .summary-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px;
        margin-top:8px;
    }
    .case-track-section .box{
        border:1px solid #e2e8f0;
        border-radius:12px;
        padding:13px 14px;
        background:#f8fafc;
    }
    .case-track-section .label{
        font-size:11px;
        color:#64748b;
        text-transform:uppercase;
        font-weight:700;
        letter-spacing:.6px;
    }
    .case-track-section .value{font-size:16px;font-weight:700;margin-top:4px;color:#0f172a;}
    .case-track-section .status-badge{
        display:inline-block;
        padding:5px 10px;
        border-radius:999px;
        font-size:12px;
        font-weight:700;
        color:#fff;
        background:#16a34a;
    }
    .case-track-section .status-badge.closed{background:#dc2626;}
    .case-track-section .title{
        margin-top:22px;
        margin-bottom:10px;
        font-size:21px;
        color:#0b1f3a;
    }
    .case-track-section .timeline{
        border:1px solid #dbeafe;
        border-left:4px solid #2563eb;
        padding:10px 12px;
        margin-bottom:10px;
        border-radius:8px;
        background:#f8fbff;
    }
    .case-track-section .muted{color:#64748b;font-size:13px;}
    .case-track-section .doc a{
        display:block;
        border:1px solid #e2e8f0;
        padding:11px 12px;
        border-radius:8px;
        margin-bottom:8px;
        text-decoration:none;
        color:#1d4ed8;
        background:#fff;
        font-weight:600;
    }
    .case-track-section .doc a:hover{background:#eff6ff;}
    .case-track-section table{
        width:100%;
        border-collapse: collapse;
        margin-top: 8px;
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:10px;
        overflow:hidden;
    }
    .case-track-section th,
    .case-track-section td{
        padding:11px 12px;
        border-bottom:1px solid #eef2f7;
        text-align:left;
        font-size:14px;
    }
    .case-track-section th{
        background:#f8fafc;
        color:#334155;
        font-weight:700;
    }
    .case-track-section tr:last-child td{
        border-bottom:none;
    }
    @media(max-width:768px){
        .case-track-section h1{font-size:32px;}
        .case-track-section .form-grid{grid-template-columns:1fr;}
        .case-track-section .summary-grid{grid-template-columns:1fr;}
        .case-track-section{padding: 45px 0 50px;}
    }
</style>

<div class="rs-breadcrumbs case-track-hero wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="breadcrumbs-inner text-center">
            <h1 class="breadcrumbs-title white-color">Track Your Case</h1>
            <ul class="breadcrumbs-meta">
                <li><a href="index.php">Home</a></li>
                <li>Track Case</li>
            </ul>
        </div>
    </div>
</div>

<section class="case-track-section">
    <div class="wrap">
        <div class="card">
            <h1>Track Your Case</h1>
            <p class="sub">Enter your case number and registered email to view latest case updates.</p>
            <form method="post">
                <div class="form-grid">
                    <input type="text" name="case_number" placeholder="Case Number (e.g. CASE-101)" required>
                    <input type="email" name="client_email" placeholder="Registered Email" required>
                    <button type="submit">Track</button>
                </div>
            </form>

            <?php if ($error !== '') { ?><div class="error"><?= htmlspecialchars($error); ?></div><?php } ?>

            <?php if ($case) { ?>
                <div class="title">Case Summary</div>
                <table>
                    <tbody>
                        <tr>
                            <th>Case Number</th>
                            <td><?= htmlspecialchars($case['case_number']); ?></td>
                            <th>Case Title</th>
                            <td><?= htmlspecialchars($case['case_title']); ?></td>
                        </tr>
                        <tr>
                            <th>Court</th>
                            <td><?= htmlspecialchars($case['court_name']); ?></td>
                            <th>Status</th>
                            <td><span class="status-badge <?= strtolower($case['status']) === 'closed' ? 'closed' : ''; ?>"><?= htmlspecialchars($case['status']); ?></span></td>
                        </tr>
                        <tr>
                            <th>Next Hearing</th>
                            <td colspan="3"><?= htmlspecialchars($case['next_hearing']); ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="title">Hearing Timeline</div>
                <?php if ($hearings && mysqli_num_rows($hearings) > 0) { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Hearing Date</th>
                                <th>Next Date</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($h = mysqli_fetch_assoc($hearings)) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($h['hearing_date']); ?></td>
                                    <td><?= htmlspecialchars($h['next_date'] ?: '-'); ?></td>
                                    <td><?= htmlspecialchars($h['remarks'] ?: 'No remarks'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p class="muted">No hearing updates yet.</p>
                <?php } ?>

                <div class="title">Documents</div>
                <?php if ($docs && mysqli_num_rows($docs) > 0) { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Document Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($d = mysqli_fetch_assoc($docs)) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($d['file_name']); ?></td>
                                    <td><a href="admin/<?= htmlspecialchars($d['file_path']); ?>" target="_blank">View / Download</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p class="muted">No documents uploaded yet.</p>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<script src="js/modernizr-2.8.3.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/rsmenu-main.js"></script>
<script src="js/jquery.nav.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/slick.min.js"></script>
<script src="js/isotope.pkgd.min.js"></script>
<script src="js/imagesloaded.pkgd.min.js"></script>
<script src="js/wow.min.js"></script>
<script src="js/skill.bars.jquery.js"></script>
<script src="js/jquery.counterup.min.js"></script>
<script src="js/waypoints.min.js"></script>
<script src="js/jquery.mb.YTPlayer.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="inc/custom-slider/js/jquery.nivo.slider.js"></script>
<script src="js/plugins.js"></script>
<script src="js/contact.form.js"></script>
<script src="js/main.js"></script>

<?php include "footer.php"; ?>
