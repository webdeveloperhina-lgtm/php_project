<?php
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/settings-utils.php';
require_once __DIR__ . '/notification_module_bootstrap.php';

if (isset($conn)) {
    ensureNotificationsTable($conn);

    if (isset($_GET['read_notification'])) {
        markAdminNotificationRead($conn, (int)$_GET['read_notification']);
        $redirectPath = strtok($_SERVER['REQUEST_URI'] ?? 'dashboard.php', '?');
        header("Location: " . $redirectPath);
        exit;
    }

    if (isset($_GET['mark_notifications']) && $_GET['mark_notifications'] === 'all') {
        markAllAdminNotificationsRead($conn);
        $redirectPath = strtok($_SERVER['REQUEST_URI'] ?? 'dashboard.php', '?');
        header("Location: " . $redirectPath);
        exit;
    }
}

$adminAvatar = getSettingValue($conn, 'admin_avatar', '../images/dhaval patel.jpg');
$adminDisplayName = getSettingValue($conn, 'admin_display_name', 'Admin');
$_SESSION['admin_username'] = $adminDisplayName;

$pageKey = basename($_SERVER['PHP_SELF'] ?? '');
$pageMap = [
    'dashboard.php' => 'Dashboard',
    'index.php' => 'Dashboard',
    'client.php' => 'Clients',
    'appointment.php' => 'Appointments',
    'consultation.php' => 'Consultations',
    'inquiries.php' => 'Inquiries',
    'cases.php' => 'Cases',
    'payments.php' => 'Payments',
    'reports.php' => 'Reports',
    'notices.php' => 'Notices',
    'tasks.php' => 'Tasks',
    'activity-log.php' => 'Activity Log',
    'settings.php' => 'Settings',
    'blogs.php' => 'Blogs',
    'add_blog.php' => 'Add Blog',
    'edit_blog.php' => 'Edit Blog',
    'view_blog.php' => 'View Blog',
    'profile.php' => 'Profile'
];
$pageLabel = $pageMap[$pageKey] ?? ucwords(str_replace(['-', '_'], ' ', pathinfo($pageKey, PATHINFO_FILENAME)));
$notificationRows = isset($conn) ? fetchAdminNotifications($conn, 8) : [];
$notificationUnread = isset($conn) ? countUnreadAdminNotifications($conn) : 0;
?>

<div class="container-fluid sb1">
<div class="row header-row">

<!-- LOGO + MENU -->

<div class="col-md-2 col-sm-4 col-xs-6 sb1-1 header-left">

<a href="#" class="atab-menu mobile-menu-btn">
<i class="fa fa-bars tab-menu"></i>
</a>

<a href="dashboard.php" class="header-logo-link">
<img src="../images/logo.png" alt="Dhaval Associates" class="brand-logo-top">
</a>

</div>

<div class="col-md-6"></div>

<!-- RIGHT HEADER -->

<div class="col-md-4 col-sm-8 col-xs-6 header-right">

<details class="admin-settings-menu">

<summary class="admin-settings-btn">
    <i class="fa fa-cog"></i>
</summary>

<ul class="admin-settings-list">
    <li class="admin-settings-head">
        <img src="<?= htmlspecialchars($adminAvatar); ?>" class="header-profile admin-dropdown-avatar">
        <div>
            <strong class="admin-settings-name"><?= htmlspecialchars($adminDisplayName); ?></strong>
            <span class="admin-settings-tagline">Manage account</span>
        </div>
    </li>
    <li><a href="profile.php"><i class="fa fa-user"></i> Update profile</a></li>
    <li class="admin-settings-separator" aria-hidden="true"></li>
    <li><a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
</ul>

</details>

<details class="admin-notif-menu">
<summary class="admin-notif-btn">
    <i class="fa fa-bell"></i>
    <?php if ($notificationUnread > 0) { ?>
        <span class="notif-badge"><?= (int)$notificationUnread; ?></span>
    <?php } ?>
</summary>

<ul class="admin-notif-list">
    <li class="notif-head">
        <strong>Notifications</strong>
        <a href="?mark_notifications=all" class="notif-mark-all">Mark all read</a>
    </li>
    <?php if (!empty($notificationRows)) { ?>
        <?php foreach ($notificationRows as $notif) { ?>
            <?php
            $target = trim((string)($notif['target_url'] ?? ''));
            $targetHref = $target !== '' ? $target : '#';
            ?>
            <li class="notif-item <?= ((int)$notif['is_read'] === 0) ? 'notif-unread' : ''; ?>">
                <a class="notif-link" href="<?= htmlspecialchars($targetHref); ?>">
                    <span class="notif-title"><?= htmlspecialchars((string)$notif['title']); ?></span>
                    <span class="notif-msg"><?= htmlspecialchars((string)$notif['message']); ?></span>
                    <span class="notif-time"><?= htmlspecialchars((string)$notif['created_at']); ?></span>
                </a>
                <?php if ((int)$notif['is_read'] === 0) { ?>
                    <a class="notif-read" href="?read_notification=<?= (int)$notif['id']; ?>">Read</a>
                <?php } ?>
            </li>
        <?php } ?>
    <?php } else { ?>
        <li class="notif-empty">No notifications yet.</li>
    <?php } ?>
</ul>
</details>

<span class="divider">|</span>

<img src="<?= htmlspecialchars($adminAvatar); ?>" class="header-profile">

<strong class="admin-name">
<?= htmlspecialchars($adminDisplayName); ?>
</strong>

</div>

</div>
</div>


<style>

/* HEADER BACKGROUND */

.sb1{
background:linear-gradient(180deg,#1f2933,#111827);
border-bottom:1px solid rgba(255,255,255,0.15);
}

/* ROW ALIGN */

.header-row{
display:flex;
align-items:center;
min-height:60px;
}

/* LEFT HEADER */

.header-left{
display:flex;
align-items:center;
gap:10px;
}

/* MENU BUTTON */

.mobile-menu-btn{
font-size:20px;
color:#fff;
text-decoration:none;
padding:6px 8px;
}

/* LOGO */

.header-logo-link{
display:flex;
align-items:center;
}

.brand-logo-top{
height:40px;
width:auto;
}

/* RIGHT HEADER */

.header-right{
display:flex;
justify-content:flex-end;
align-items:center;
gap:12px;
color:#fff;
}

/* PROFILE IMAGE */

.header-profile{
width:34px;
height:34px;
border-radius:50%;
object-fit:cover;
border:2px solid #ffffff30;
}

/* ADMIN NAME */

.admin-name{
font-weight:500;
font-size:14px;
}

/* SETTINGS BUTTON */

.admin-settings-btn{
cursor:pointer;
color:#fff;
list-style:none;
font-size:18px;
}

/* SETTINGS DROPDOWN */

.admin-settings-menu{
position:relative;
}

.admin-notif-menu{
position:relative;
}

.admin-notif-btn{
cursor:pointer;
color:#fff;
list-style:none;
font-size:18px;
position:relative;
display:flex;
align-items:center;
justify-content:center;
width:28px;
height:28px;
}

.notif-badge{
position:absolute;
top:-6px;
right:-8px;
min-width:18px;
height:18px;
padding:0 5px;
border-radius:999px;
background:#ef4444;
color:#fff;
font-size:11px;
font-weight:700;
line-height:18px;
text-align:center;
}

.admin-settings-list{
position:absolute;
right:0;
top:34px;
background:#1f2933;
border-radius:6px;
padding:8px 0;
min-width:140px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.admin-notif-list{
position:absolute;
right:0;
top:34px;
background:#1f2933;
border-radius:8px;
padding:8px 0;
min-width:320px;
max-width:360px;
max-height:380px;
overflow:auto;
box-shadow:0 8px 22px rgba(0,0,0,0.28);
z-index:999;
}

.admin-settings-list li{
list-style:none;
}

.notif-head{
display:flex;
align-items:center;
justify-content:space-between;
padding:8px 12px 10px;
border-bottom:1px solid rgba(255,255,255,0.12);
}

.notif-head strong{
font-size:14px;
color:#fff;
}

.notif-mark-all{
font-size:12px;
color:#93c5fd;
text-decoration:none;
}

.notif-mark-all:hover{
text-decoration:underline;
}

.notif-item{
padding:8px 12px;
border-bottom:1px solid rgba(255,255,255,0.06);
}

.notif-unread{
background:rgba(30,64,175,0.18);
}

.notif-link{
display:block;
text-decoration:none;
color:#e5e7eb;
}

.notif-title{
display:block;
font-size:13px;
font-weight:600;
color:#fff;
line-height:1.3;
}

.notif-msg{
display:block;
font-size:12px;
color:#cbd5e1;
margin-top:2px;
line-height:1.3;
}

.notif-time{
display:block;
font-size:11px;
color:#93a5ba;
margin-top:4px;
}

.notif-read{
display:inline-block;
margin-top:6px;
font-size:11px;
color:#93c5fd;
text-decoration:none;
}

.notif-read:hover{
text-decoration:underline;
}

.notif-empty{
padding:12px;
font-size:13px;
color:#cbd5e1;
}

.admin-settings-list a{
display:block;
padding:8px 14px;
color:#fff;
text-decoration:none;
font-size:14px;
}

.admin-settings-list a:hover{
background:#374151;
}

.admin-settings-head{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 16px;
    border-bottom:1px solid rgba(255,255,255,0.15);
}

.admin-dropdown-avatar{
    width:38px;
    height:38px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,0.25);
    object-fit:cover;
}

.admin-settings-name{
    display:block;
    font-size:15px;
    font-weight:600;
}

.admin-settings-tagline{
    font-size:12px;
    color:#b4c1ce;
}

.admin-settings-list li a{
    display:flex;
    align-items:center;
    gap:8px;
    padding:10px 16px;
}

.admin-settings-list li a i{
    width:18px;
    text-align:center;
}

.admin-settings-separator{
    height:1px;
    margin:4px 0;
    background:rgba(255,255,255,0.08);
}

/* DIVIDER */

.divider{
color:#9ca3af;
}

/* MOBILE DESIGN */

@media(max-width:768px){

.header-row{
padding:0 10px;
}

.brand-logo-top{
height:34px;
}

.header-right{
gap:8px;
}

.admin-name{
display:none;
}

.header-profile{
width:30px;
height:30px;
}

.mobile-menu-btn{
font-size:22px;
}

}

/* EXTRA SMALL MOBILE */

@media(max-width:480px){

.brand-logo-top{
height:30px;
}

.header-profile{
width:28px;
height:28px;
}

}

@media (max-width: 767px) {
  .sb2 {
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
  .sb2-2 {
    padding: 100px 10px 12px !important;
  }
}

</style>
