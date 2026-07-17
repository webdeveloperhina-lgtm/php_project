<?php

function tableExists(mysqli $conn, string $tableName): bool
{
    $tableEsc = mysqli_real_escape_string($conn, $tableName);
    $q = mysqli_query($conn, "SHOW TABLES LIKE '$tableEsc'");
    return $q && mysqli_num_rows($q) > 0;
}

function columnExists(mysqli $conn, string $tableName, string $columnName): bool
{
    $tableEsc = mysqli_real_escape_string($conn, $tableName);
    $colEsc = mysqli_real_escape_string($conn, $columnName);
    $q = mysqli_query($conn, "SHOW COLUMNS FROM `$tableEsc` LIKE '$colEsc'");
    return $q && mysqli_num_rows($q) > 0;
}

function fetchBlockedDates(mysqli $conn, int $limitPerDay = 5): array
{
    $blocked = [];
    $reasons = [];
    $dailyCounts = [];

    if (tableExists($conn, 'blocked_dates') && columnExists($conn, 'blocked_dates', 'block_date')) {
        $reasonColExists = columnExists($conn, 'blocked_dates', 'reason');
        $sql = $reasonColExists
            ? "SELECT block_date, reason FROM blocked_dates"
            : "SELECT block_date, '' AS reason FROM blocked_dates";
        $q = mysqli_query($conn, $sql);
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                $d = trim((string)($row['block_date'] ?? ''));
                if ($d === '') {
                    continue;
                }
                $blocked[$d] = true;
                $r = trim((string)($row['reason'] ?? ''));
                if ($r !== '') {
                    $reasons[$d] = $r;
                }
            }
        }
    }

    if (tableExists($conn, 'appointments') && columnExists($conn, 'appointments', 'appointment_date')) {
        $hasStatus = columnExists($conn, 'appointments', 'status');
        $sql = "SELECT appointment_date AS d, COUNT(*) AS c FROM appointments";
        if ($hasStatus) {
            $sql .= " WHERE status <> 'Rejected'";
        }
        $sql .= " GROUP BY appointment_date";
        $q = mysqli_query($conn, $sql);
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                $d = trim((string)($row['d'] ?? ''));
                if ($d === '') {
                    continue;
                }
                $dailyCounts[$d] = ($dailyCounts[$d] ?? 0) + (int)($row['c'] ?? 0);
            }
        }
    }

    if (tableExists($conn, 'consultation') && columnExists($conn, 'consultation', 'appointment_date')) {
        $hasStatus = columnExists($conn, 'consultation', 'status');
        $sql = "SELECT appointment_date AS d, COUNT(*) AS c FROM consultation";
        if ($hasStatus) {
            $sql .= " WHERE status <> 'Rejected'";
        }
        $sql .= " GROUP BY appointment_date";
        $q = mysqli_query($conn, $sql);
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                $d = trim((string)($row['d'] ?? ''));
                if ($d === '') {
                    continue;
                }
                $dailyCounts[$d] = ($dailyCounts[$d] ?? 0) + (int)($row['c'] ?? 0);
            }
        }
    }

    if (tableExists($conn, 'inquiries')) {
        $dateExpr = '';
        if (columnExists($conn, 'inquiries', 'appointment_date')) {
            $dateExpr = 'appointment_date';
        } elseif (columnExists($conn, 'inquiries', 'created_at')) {
            $dateExpr = 'DATE(created_at)';
        }

        if ($dateExpr !== '') {
            $q = mysqli_query($conn, "SELECT $dateExpr AS d, COUNT(*) AS c FROM inquiries GROUP BY d");
            if ($q) {
                while ($row = mysqli_fetch_assoc($q)) {
                    $d = trim((string)($row['d'] ?? ''));
                    if ($d === '') {
                        continue;
                    }
                    $dailyCounts[$d] = ($dailyCounts[$d] ?? 0) + (int)($row['c'] ?? 0);
                }
            }
        }
    }

    foreach ($dailyCounts as $date => $count) {
        if ($count >= $limitPerDay) {
            $blocked[$date] = true;
            if (!isset($reasons[$date])) {
                $reasons[$date] = 'Slots full';
            }
        }
    }

    $blockedDates = array_keys($blocked);
    sort($blockedDates);

    return [
        'blocked_dates' => $blockedDates,
        'reasons' => $reasons,
        'limit_per_day' => $limitPerDay
    ];
}

