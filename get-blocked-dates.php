<?php
include "db.php";
require_once __DIR__ . "/blocked_dates_helper.php";

header("Content-Type: application/json; charset=UTF-8");
echo json_encode(fetchBlockedDates($conn, 5));
