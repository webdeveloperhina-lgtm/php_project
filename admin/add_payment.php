<?php
include "../db.php";
include "payment_module_bootstrap.php";
ensurePaymentsTable($conn);

$caseOptions = mysqli_query($conn, "SELECT case_number, client_name FROM cases ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Payment</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{font-family:'Segoe UI', Arial, sans-serif;background:#f4f6f9;}
        .content{
            max-width:860px;
            margin:24px;
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:14px;
            box-shadow:0 12px 30px rgba(15,23,42,0.08);
            padding:24px;
        }
        h2{margin:0 0 16px;}
        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }
        .field{display:flex;flex-direction:column;gap:6px;}
        .field label{font-size:13px;font-weight:700;color:#334155;}
        .field input,.field select,.field textarea{
            border:1px solid #cbd5e1;
            border-radius:8px;
            padding:10px;
            font-size:14px;
            width:100%;
        }
        .field textarea{min-height:100px;resize:vertical;}
        .field.full{grid-column:1/-1;}
        .actions{display:flex;gap:8px;margin-top:16px;}
        .btnx{
            text-decoration:none;
            border:0;
            border-radius:8px;
            padding:10px 14px;
            font-weight:700;
            font-size:13px;
            cursor:pointer;
        }
        .save{background:#2563eb;color:#fff;}
        .cancel{background:#e5e7eb;color:#111827;}
        @media (max-width: 768px){
            .content{margin:12px;padding:16px;}
            .grid{grid-template-columns:1fr;}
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
    <h2>Add Payment</h2>
    <form method="post" action="save_payment.php">
        <div class="grid">
            <div class="field">
                <label>Payment ID</label>
                <input type="text" name="payment_id" value="PAY-<?= date('YmdHis'); ?>" required>
            </div>
            <div class="field">
                <label>Case Number</label>
                <input list="case_list" type="text" name="case_number" id="case_number" placeholder="e.g. CASE-101" required>
                <datalist id="case_list">
                    <?php if ($caseOptions) { while ($c = mysqli_fetch_assoc($caseOptions)) { ?>
                        <option value="<?= htmlspecialchars($c['case_number']); ?>" data-client="<?= htmlspecialchars($c['client_name']); ?>"></option>
                    <?php } } ?>
                </datalist>
            </div>
            <div class="field">
                <label>Client Name</label>
                <input type="text" name="client_name" id="client_name" required>
            </div>
            <div class="field">
                <label>Payment Date</label>
                <input type="date" name="payment_date" value="<?= date('Y-m-d'); ?>" required>
            </div>
            <div class="field">
                <label>Total Fee (Rs.)</label>
                <input type="number" name="amount" id="amount" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label>Paid Amount (Rs.)</label>
                <input type="number" name="paid_amount" id="paid_amount" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label>Payment Method</label>
                <select name="method" required>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>
            <div class="field">
                <label>Status</label>
                <input type="text" id="status_preview" value="Pending" readonly>
            </div>
            <div class="field full">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional notes..."></textarea>
            </div>
        </div>
        <div class="actions">
            <button class="btnx save" type="submit">Save Payment</button>
            <a class="btnx cancel" href="payments.php">Back</a>
        </div>
    </form>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
<script>
(function(){
    var amountInput = document.getElementById('amount');
    var paidInput = document.getElementById('paid_amount');
    var statusPreview = document.getElementById('status_preview');
    var caseInput = document.getElementById('case_number');
    var clientInput = document.getElementById('client_name');

    function updateStatus(){
        var amount = parseFloat(amountInput.value || '0');
        var paid = parseFloat(paidInput.value || '0');
        var status = 'Pending';
        if (paid <= 0) status = 'Pending';
        else if (paid >= amount && amount > 0) status = 'Paid';
        else status = 'Partial';
        statusPreview.value = status;
    }

    function autoFillClient(){
        var val = caseInput.value;
        var opts = document.querySelectorAll('#case_list option');
        for (var i = 0; i < opts.length; i++) {
            if (opts[i].value === val) {
                var client = opts[i].getAttribute('data-client') || '';
                if (client && !clientInput.value) clientInput.value = client;
                break;
            }
        }
    }

    amountInput.addEventListener('input', updateStatus);
    paidInput.addEventListener('input', updateStatus);
    caseInput.addEventListener('change', autoFillClient);
})();
</script>
</body>
</html>

