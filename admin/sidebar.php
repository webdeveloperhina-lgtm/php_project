<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$adminBase = preg_replace('#/admin/.*$#', '/admin', $scriptPath);
if ($adminBase === '' || $adminBase === $scriptPath) {
  $adminBase = '/admin';
}

function menuActive($pages, $currentPage)
{
  return in_array($currentPage, $pages, true) ? 'active' : '';
}
?>

<div class="adv-sidebar">

  <div class="adv-logo">
    <i class="fa fa-balance-scale"></i>
    <span>Advocate Panel</span>
  </div>

  <ul class="adv-menu">
    <li class="<?php echo menuActive(['dashboard.php', 'index.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/dashboard.php">
        <i class="fa fa-home"></i> Dashboard
      </a>
    </li>
    <li class="<?php echo menuActive(['client.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/client.php">
        <i class="fa fa-users"></i> Clients
      </a>
    </li>
    <li class="<?php echo menuActive(['appointment.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/appointment.php">
        <i class="fa fa-calendar"></i> Appointments
      </a>
    </li>
    <li class="<?php echo menuActive(['consultation.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/consultation.php">
        <i class="fa fa-comments"></i> Consultations
      </a>
    </li>
    <li class="<?php echo menuActive(['inquiries.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/inquiries.php">
        <i class="fa fa-envelope"></i> Inquiries
      </a>
    </li>
    <li class="<?php echo menuActive(['cases.php', 'add_case.php', 'view_case.php', 'edit_case.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/cases.php">
        <i class="fa fa-briefcase"></i> Cases
      </a>
    </li>
    <li class="<?php echo menuActive(['payments.php', 'add_payment.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/payments.php">
        <i class="fa fa-inr"></i> Payments
      </a>
    </li>
    <li class="<?php echo menuActive(['reports.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/reports.php">
        <i class="fa fa-line-chart"></i> Reports
      </a>
    </li>
    <li class="<?php echo menuActive(['notices.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/notices.php">
        <i class="fa fa-bullhorn"></i> Notices
      </a>
    </li>
    <li class="<?php echo menuActive(['tasks.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/tasks.php">
        <i class="fa fa-tasks"></i> Tasks
      </a>
    </li>
    <li class="<?php echo menuActive(['activity-log.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/activity-log.php">
        <i class="fa fa-history"></i> Activity Log
      </a>
    </li>
    <li class="<?php echo menuActive(['blogs.php', 'add_blog.php', 'edit_blog.php', 'view_blog.php'], $currentPage); ?>">
      <a href="<?php echo $adminBase; ?>/blogs.php">
        <i class="fa fa-credit-card"></i>  Blogs
      </a>
    </li>
    <!-- <li>
      <a href="view_blog.php">
        <i class="fa fa-cog"></i> View Blog
      </a>
    </li> -->
    <li>
      <a href="<?php echo $adminBase; ?>/logout.php">
        <i class="fa fa-power-off"></i> Logout
      </a>
    </li>
  </ul>

</div>
<div class="sidebar-overlay"></div>
<style>
  /* ------sidebarr CSS------ */

/*------client php css----- */
.main-content{
    padding: 30px;
    background: #f4f6f9;
    min-height: 100vh;
}

.table-container{
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}

.styled-table{
    width: 100%;
    border-collapse: collapse;
}

.styled-table thead{
    background: #2c3e50;
    color: #fff;
}

.styled-table th,
.styled-table td{
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.styled-table tr:hover{
    background: #f1f1f1;
}



.logo {
    font-size: 20px;
    font-weight: 600;
    color: #1e88e5;
}

.logo i {
    margin-right: 8px;
}

.main-content {
  margin-left: 240px;
  padding: 24px;
  background: #f4f6f9;
  min-height: calc(100vh - 56px);
}

/* Consistent admin page heading style */
.sb2-2 h2 {
  position: relative;
  display: inline-flex;
  align-items: center;
  margin-bottom: 20px;
}

.sb2-2 h2::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -8px;
  width: 120px;
  height: 3px;
  border-radius: 999px;
  background: linear-gradient(90deg, #c6a15b, rgba(198, 161, 91, 0));
}


.adv-sidebar {
  width: 240px;
  height: calc(100vh - 56px);
  position: fixed;
  left: 0;
  top: 56px;
  background: linear-gradient(180deg, #1f2933, #111827);
  color: #fff;
  font-family: 'Segoe UI', sans-serif;
  overflow-y: auto;
  z-index: 1002;
  transition: transform 0.25s ease;
}

.adv-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 28px 20px 20px;
  font-size: 18px;
  font-weight: 600;
  border-bottom: 1px solid rgba(255,255,255,0.15);
}

.adv-logo i {
  font-size: 22px;
}

.adv-menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.adv-menu li a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 20px;
  color: #cbd5e1;
  text-decoration: none;
  font-size: 15px;
  transition: all 0.3s ease;
}

.adv-menu li a i {
  width: 20px;
  text-align: center;
}

.adv-menu li a:hover,
.adv-menu li.active a {
  background: rgba(255,255,255,0.12);
  color: #fff;
}

.sidebar-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  z-index: 1001;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s ease;
}

@media (min-width: 993px) {
  .sidebar-overlay {
    display: none;
  }
}

@media (max-width: 992px) {
  .adv-sidebar {
    top: 0;
    height: 100vh;
    transform: translateX(-100%);
  }

  .main-content,
  .sb2-2 {
    margin-left: 0 !important;
    width: 100% !important;
  }

  body.sidebar-open .adv-sidebar {
    transform: translateX(0);
  }

  body.sidebar-open .sidebar-overlay {
    opacity: 1;
    pointer-events: auto;
  }
}
</style>
<script>
(function () {
  var body = document.body;
  var openBtn = document.querySelector('.atab-menu');
  var closeBtn = document.querySelector('.btn-close-menu');
  var overlay = document.querySelector('.sidebar-overlay');

  if (!openBtn || !overlay) return;

  function openSidebar(e) {
    if (e) e.preventDefault();
    body.classList.add('sidebar-open');
    if (closeBtn) closeBtn.style.display = 'inline-block';
  }

  function closeSidebar(e) {
    if (e) e.preventDefault();
    body.classList.remove('sidebar-open');
    if (closeBtn) closeBtn.style.display = 'none';
  }

  ['click', 'touchstart', 'pointerdown'].forEach(function (evt) {
    openBtn.addEventListener(evt, openSidebar, { passive: false });
  });
  if (closeBtn) {
    ['click', 'touchstart', 'pointerdown'].forEach(function (evt) {
      closeBtn.addEventListener(evt, closeSidebar, { passive: false });
    });
  }
  ['click', 'touchstart', 'pointerdown'].forEach(function (evt) {
    overlay.addEventListener(evt, closeSidebar, { passive: false });
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 992) {
      closeSidebar();
    }
  });
})();
</script>
