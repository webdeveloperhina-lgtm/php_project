<?php
include "../db.php";
include "activity_logger.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_title VARCHAR(255) NOT NULL,
    priority ENUM('High','Medium','Low') NOT NULL DEFAULT 'Medium',
    due_date DATE NOT NULL,
    assigned_to VARCHAR(120) DEFAULT NULL,
    status ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$postMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_task') {
        $taskTitle = mysqli_real_escape_string($conn, trim($_POST['task_title'] ?? ''));
        $priority = trim($_POST['priority'] ?? 'Medium');
        $dueDate = mysqli_real_escape_string($conn, trim($_POST['due_date'] ?? ''));
        $assignedTo = mysqli_real_escape_string($conn, trim($_POST['assigned_to'] ?? ''));
        $initialStatus = trim($_POST['initial_status'] ?? 'Pending');

        if (!in_array($priority, ['High', 'Medium', 'Low'], true)) {
            $priority = 'Medium';
        }
        if (!in_array($initialStatus, ['Pending', 'In Progress', 'Completed'], true)) {
            $initialStatus = 'Pending';
        }

        $today = date('Y-m-d');
        $dueTs = strtotime($dueDate);
        if ($taskTitle !== '' && $dueDate !== '' && $dueTs !== false && $dueDate >= $today && date('w', $dueTs) != 0) {
            $priorityEsc = mysqli_real_escape_string($conn, $priority);
            $statusEsc = mysqli_real_escape_string($conn, $initialStatus);
            mysqli_query(
                $conn,
                "INSERT INTO tasks (task_title, priority, due_date, assigned_to, status, created_at)
                 VALUES ('$taskTitle', '$priorityEsc', '$dueDate', '$assignedTo', '$statusEsc', NOW())"
            );
            if (mysqli_affected_rows($conn) > 0) {
                logActivity($conn, 'Tasks', 'Task created: ' . $taskTitle . ' (' . $initialStatus . ')', 'Success');
            }
            $postMessage = 'Task added successfully.';
        } else {
            $postMessage = 'Please enter valid task data (no past/Sunday due date).';
        }
    }

    if ($action === 'set_status' || ($action === 'update_status' || ($action === '' && isset($_POST['id'], $_POST['task_status'])))) {
        $id = (int)($_POST['id'] ?? 0);
        $status = trim($_POST['new_status'] ?? ($_POST['task_status'] ?? 'Pending'));
        if (in_array($status, ['Pending', 'In Progress', 'Completed'], true) && $id > 0) {
            $statusEsc = mysqli_real_escape_string($conn, $status);
            $rowQ = mysqli_query($conn, "SELECT task_title FROM tasks WHERE id=$id LIMIT 1");
            $taskName = '';
            if ($rowQ && $r = mysqli_fetch_assoc($rowQ)) {
                $taskName = $r['task_title'];
            }
            mysqli_query($conn, "UPDATE tasks SET status='$statusEsc' WHERE id=$id");
            if (mysqli_affected_rows($conn) >= 0) {
                logActivity($conn, 'Tasks', 'Task status updated: ' . ($taskName !== '' ? $taskName : ('ID ' . $id)) . ' -> ' . $status, 'Updated');
            }
            $postMessage = 'Task status updated.';
        } else {
            $postMessage = 'Invalid task status update request.';
        }
    }

    if ($action === 'delete_task') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $rowQ = mysqli_query($conn, "SELECT task_title FROM tasks WHERE id=$id LIMIT 1");
            $taskName = '';
            if ($rowQ && $r = mysqli_fetch_assoc($rowQ)) {
                $taskName = $r['task_title'];
            }
            mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
            if (mysqli_affected_rows($conn) > 0) {
                logActivity($conn, 'Tasks', 'Task deleted: ' . ($taskName !== '' ? $taskName : ('ID ' . $id)), 'Deleted');
            }
            $postMessage = 'Task deleted.';
        } else {
            $postMessage = 'Invalid delete request.';
        }
    }
}

$rawFilter = trim($_GET['filter_status'] ?? ($_GET['status'] ?? ''));
$filterMap = [
    'pending' => 'Pending',
    'in progress' => 'In Progress',
    'in_progress' => 'In Progress',
    'inprogress' => 'In Progress',
    'completed' => 'Completed'
];
$filterKey = strtolower($rawFilter);
$filterStatus = $filterMap[$filterKey] ?? '';
$where = '';
if ($filterStatus !== '') {
    $statusEsc = mysqli_real_escape_string($conn, $filterStatus);
    $where = " WHERE status='$statusEsc' ";
}

$tasksQ = mysqli_query(
    $conn,
    "SELECT * FROM tasks
     $where
     ORDER BY
     CASE status
        WHEN 'Pending' THEN 1
        WHEN 'In Progress' THEN 2
        WHEN 'Completed' THEN 3
        ELSE 4
     END,
     due_date ASC, id DESC"
);

$summaryQ = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_tasks,
        SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) AS progress_count,
        SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed_count
     FROM tasks"
);
$summary = $summaryQ ? mysqli_fetch_assoc($summaryQ) : ['total_tasks' => 0, 'pending_count' => 0, 'progress_count' => 0, 'completed_count' => 0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tasks</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;}
        .content{margin:24px;background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);}
        .cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin:12px 0 16px;}
        .cardx{border-radius:10px;padding:10px 12px;color:#fff;}
        .cardx span{display:block;font-size:12px;opacity:.9;}
        .cardx b{font-size:22px;line-height:1.2;}
        .c1{background:#1d4ed8;} .c2{background:#dc2626;} .c3{background:#d97706;} .c4{background:#15803d;}
        .add-wrap{border:1px solid #e2e8f0;border-radius:10px;padding:12px;margin-bottom:14px;background:#f8fafc;}
        .grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:8px;}
        .grid input,.grid select{border:1px solid #cbd5e1;border-radius:8px;padding:9px;width:100%;}
        .save-btn{border:0;background:#2563eb;color:#fff;padding:9px 14px;border-radius:8px;font-weight:700;}
        .filters{display:flex;gap:8px;align-items:center;margin-bottom:12px;flex-wrap:wrap;}
        .filters select{border:1px solid #cbd5e1;border-radius:8px;padding:8px 10px;}
        .flink{background:#e5e7eb;color:#111827;text-decoration:none;padding:8px 12px;border-radius:8px;font-weight:700;}
        .task-card{border:1px solid #e2e8f0;border-radius:10px;padding:12px;margin-bottom:10px;}
        .rowx{display:flex;align-items:center;justify-content:space-between;gap:10px;}
        .tag{display:inline-block;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:700;color:#fff;}
        .p-high{background:#dc2626;}.p-med{background:#f59e0b;}.p-low{background:#16a34a;}
        .s-pending{background:#ef4444;} .s-progress{background:#f59e0b;} .s-completed{background:#16a34a;}
        .muted{color:#64748b;font-size:13px;}
        .top{display:flex;align-items:center;justify-content:space-between;}
        .btnx{background:#2563eb;color:#fff;text-decoration:none;padding:9px 12px;border-radius:8px;font-weight:700;font-size:13px;}
        .actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-top:8px;}
        .actions form{display:flex;gap:6px;align-items:center;}
        .actions select{border:1px solid #cbd5e1;border-radius:8px;padding:6px 8px;font-size:12px;}
        .act-btn{border:0;border-radius:6px;padding:6px 10px;font-size:12px;font-weight:700;}
        .up-btn{background:#0ea5e9;color:#fff;}
        .del-btn{background:#dc2626;color:#fff;}
        .msg{margin:0 0 10px;font-weight:700;color:#15803d;}
        .empty{color:#64748b;padding:12px;border:1px dashed #cbd5e1;border-radius:8px;background:#f8fafc;}
        @media (max-width:992px){
            .content{margin:12px;}
            .cards{grid-template-columns:1fr 1fr;}
            .grid{grid-template-columns:1fr;}
        }
        @media (max-width:768px){
            .cards{grid-template-columns:1fr;}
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
    <div class="top">
        <h2>Task Manager</h2>
    </div>

    <?php if (!empty($postMessage) || isset($_GET['msg'])) { ?>
        <p class="msg">
            <?php
            if (!empty($postMessage)) {
                echo htmlspecialchars($postMessage);
            } elseif ($_GET['msg'] === 'added') echo 'Task added successfully.';
            elseif ($_GET['msg'] === 'updated') echo 'Task status updated.';
            elseif ($_GET['msg'] === 'deleted') echo 'Task deleted.';
            elseif ($_GET['msg'] === 'invalid') echo 'Please enter valid task data (no past/Sunday due date).';
            ?>
        </p>
    <?php } ?>

    <div class="cards">
        <div class="cardx c1"><span>Total Tasks</span><b><?= (int)$summary['total_tasks']; ?></b></div>
        <div class="cardx c2"><span>Pending</span><b><?= (int)$summary['pending_count']; ?></b></div>
        <div class="cardx c3"><span>In Progress</span><b><?= (int)$summary['progress_count']; ?></b></div>
        <div class="cardx c4"><span>Completed</span><b><?= (int)$summary['completed_count']; ?></b></div>
    </div>

    <div class="add-wrap" id="addTaskForm">
        <form method="post">
            <input type="hidden" name="action" value="add_task">
            <div class="grid">
                <input type="text" name="task_title" placeholder="Task title (e.g. Draft affidavit for CASE-106)" required>
                <select name="priority" required>
                    <option value="High">High</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="Low">Low</option>
                </select>
                <input type="date" name="due_date" required>
                <input type="text" name="assigned_to" placeholder="Assigned to (e.g. Advocate)" required>
                <select name="initial_status" required>
                    <option value="Pending" selected>Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
                <button class="save-btn" type="submit">Save</button>
            </div>
        </form>
    </div>

    <?php if ($tasksQ && mysqli_num_rows($tasksQ) > 0) { ?>
        <?php while ($task = mysqli_fetch_assoc($tasksQ)) { ?>
            <?php
            $priorityClass = $task['priority'] === 'High' ? 'p-high' : ($task['priority'] === 'Medium' ? 'p-med' : 'p-low');
            $statusClass = $task['status'] === 'Pending' ? 's-pending' : ($task['status'] === 'In Progress' ? 's-progress' : 's-completed');
            ?>
            <div class="task-card">
                <div class="rowx">
                    <strong><?= htmlspecialchars($task['task_title']); ?></strong>
                    <span class="tag <?= $priorityClass; ?>"><?= htmlspecialchars($task['priority']); ?></span>
                </div>
                <div class="muted">
                    Due: <?= htmlspecialchars($task['due_date']); ?> |
                    Assigned: <?= htmlspecialchars($task['assigned_to'] ?: 'N/A'); ?> |
                    Status: <span class="tag <?= $statusClass; ?>"><?= htmlspecialchars($task['status']); ?></span>
                </div>
                <div class="actions">
                    <form method="post" onsubmit="return confirm('Delete this task?');">
                        <input type="hidden" name="action" value="delete_task">
                        <input type="hidden" name="id" value="<?= (int)$task['id']; ?>">
                        <button class="act-btn del-btn" type="submit">Delete</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p class="empty">No tasks found. Add your first real task from the form above.</p>
    <?php } ?>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
