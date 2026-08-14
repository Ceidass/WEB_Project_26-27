<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION["username"])){
    echo json_encode(["success" => false]);
    exit();
}

include "db.php";

$conn = dbconn();

$username = $_SESSION["username"];

$stmt = mysqli_prepare(
    $conn,
    "UPDATE notifications
     SET status = 'read'
     WHERE username = ?
       AND status = 'unread'
       AND created_at >= NOW() - INTERVAL 48 HOUR"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

dbdisconn($conn);

echo json_encode(["success" => true]);