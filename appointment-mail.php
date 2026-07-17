<?php
include "db.php";
require_once __DIR__ . "/blocked_dates_helper.php";
require_once __DIR__ . "/admin/notification_module_bootstrap.php";

header("Content-Type: text/html; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Invalid request";
    exit;
}

$name    = trim($_POST["name"] ?? "");
$email   = trim($_POST["email"] ?? "");
$mobile  = trim($_POST["mobile"] ?? "");
$date    = trim($_POST["date"] ?? "");
$service = trim($_POST["service"] ?? "");
$hour    = trim($_POST["appointment_hour"] ?? "");
$minute  = trim($_POST["appointment_minute"] ?? "");
$ampm    = trim($_POST["appointment_ampm"] ?? "");
$source  = trim($_POST["source"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name == "" || $email == "" || $mobile == "" || $date == "") {
    echo "Missing required fields";
    exit;
}

$blockedData = fetchBlockedDates($conn, 5);
if (in_array($date, $blockedData['blocked_dates'], true)) {
    echo "Selected date is blocked/full. Please choose another date.";
    exit;
}

$timeDisplay = "";
if ($hour !== "" && $minute !== "" && $ampm !== "") {
    $timeDisplay = $hour . ":" . $minute . " " . $ampm;
}

$metaLines = [];
if ($service !== "") {
    $metaLines[] = "Service: " . $service;
}
if ($timeDisplay !== "") {
    $metaLines[] = "Time: " . $timeDisplay;
}
if ($source !== "") {
    $metaLines[] = "Source: " . $source;
}

$fullMessage = $message;
if (!empty($metaLines)) {
    $fullMessage = implode("\n", $metaLines) . "\n\n" . $message;
}

$insertOk = false;
$isConsultationSource = ($source === 'home_consultation');

if ($isConsultationSource) {
    # ENSURE CONSULTATION TABLE EXISTS (safe)
    $createConsultationTable = "CREATE TABLE IF NOT EXISTS consultation (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        mobile VARCHAR(20) NOT NULL,
        appointment_date DATE NOT NULL,
        service VARCHAR(120) NULL,
        appointment_time VARCHAR(20) NULL,
        source VARCHAR(80) NULL,
        message TEXT NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $createConsultationTable);

    # DATABASE INSERT INTO consultation (dynamic by existing columns)
    $consultationColumns = [];
    $colResult = mysqli_query($conn, "SHOW COLUMNS FROM consultation");
    if ($colResult) {
        while ($col = mysqli_fetch_assoc($colResult)) {
            $consultationColumns[] = $col['Field'];
        }
    }

    $insertMap = [
        'name' => $name,
        'email' => $email,
        'mobile' => $mobile,
        'appointment_date' => $date,
        'service' => $service,
        'appointment_time' => $timeDisplay,
        'appointment_hour' => $hour,
        'appointment_minute' => $minute,
        'appointment_ampm' => $ampm,
        'source' => $source,
        'message' => $fullMessage,
        'status' => 'Pending',
        'created_at' => date('Y-m-d H:i:s')
    ];

    $fields = [];
    $values = [];
    foreach ($insertMap as $colName => $colValue) {
        if (in_array($colName, $consultationColumns, true)) {
            $fields[] = "`" . $colName . "`";
            $values[] = "'" . mysqli_real_escape_string($conn, (string)$colValue) . "'";
        }
    }

    if (!empty($fields)) {
        $insertSql = "INSERT INTO consultation (" . implode(",", $fields) . ") VALUES (" . implode(",", $values) . ")";
        $insertOk = mysqli_query($conn, $insertSql) ? true : false;
    }
} else {
    # Default appointment sources (header popup / appointment page)
    $stmt = $conn->prepare(
        "INSERT INTO appointments (name,email,mobile,appointment_date,message)
         VALUES (?,?,?,?,?)"
    );
    if ($stmt) {
        $stmt->bind_param("sssss", $name, $email, $mobile, $date, $fullMessage);
        $insertOk = $stmt->execute() ? true : false;
        $stmt->close();
    }
}

if ($insertOk) {
    if ($isConsultationSource) {
        createAdminNotification(
            $conn,
            'consultation',
            'New consultation request: ' . $name,
            'Date: ' . $date . ($timeDisplay !== '' ? ' | Time: ' . $timeDisplay : ''),
            'consultation.php'
        );
    } else {
        createAdminNotification(
            $conn,
            'appointment',
            'New appointment request: ' . $name,
            'Date: ' . $date . ($timeDisplay !== '' ? ' | Time: ' . $timeDisplay : ''),
            'appointment.php'
        );
    }

    $adminEmail = "webdeveloperhina@gmail.com";

    $subject = "New Appointment Request";

    $fromEmail = "no-reply@yourdomain.com";
    $fromName  = "Appointment System";

    $safeName = htmlspecialchars($name);
    $safeEmail = htmlspecialchars($email);
    $safeMobile = htmlspecialchars($mobile);
    $safeDate = htmlspecialchars($date);
    $safeMessage = nl2br(htmlspecialchars($fullMessage));

$htmlMessage = '
<div style="font-family:Arial;background:#f6f7fb;padding:20px;">
<div style="max-width:600px;margin:auto;background:#ffffff;border-radius:8px;border:1px solid #eee;">

<div style="background:#000;color:#fff;padding:15px;">
<h2 style="margin:0;">New Appointment Request</h2>
</div>

<div style="padding:20px;">

<table style="width:100%;">

<tr>
<td><b>Name</b></td>
<td>'.$safeName.'</td>
</tr>

<tr>
<td><b>Email</b></td>
<td>'.$safeEmail.'</td>
</tr>

<tr>
<td><b>Mobile</b></td>
<td>'.$safeMobile.'</td>
</tr>

<tr>
<td><b>Appointment Date</b></td>
<td>'.$safeDate.'</td>
</tr>

<tr>
<td><b>Service</b></td>
<td>'.htmlspecialchars($service).'</td>
</tr>

<tr>
<td><b>Time</b></td>
<td>'.htmlspecialchars($timeDisplay).'</td>
</tr>

<tr>
<td><b>Message</b></td>
<td>'.$safeMessage.'</td>
</tr>

</table>

</div>

</div>
</div>
';

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: ".$fromName." <".$fromEmail.">\r\n";

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $headers .= "Reply-To: ".$email."\r\n";
}

@mail($adminEmail,$subject,$htmlMessage,$headers);


# USER THANK YOU MAIL

$userSubject = "Appointment Request Received";

$userMessage = "
Dear $name,

Thank you for booking an appointment.

We received your request.

Appointment Date: $date
Service: $service
Time: $timeDisplay
Mobile: $mobile

We will contact you soon.

Regards
Advocate Office
";

$userHeaders = "From: Advocate Office <".$fromEmail.">\r\n";

@mail($email,$userSubject,$userMessage,$userHeaders);


header("Location: thank-you.php");
exit;

}
else{
echo "Database error";
}
?>
