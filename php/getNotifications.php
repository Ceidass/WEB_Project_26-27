<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION["username"])){
    echo json_encode([
        "success" => false,
        "notifications" => [],
        "unread_count" => 0
    ]);
    exit();
}

include "db.php";

$conn = dbconn();

$username = $_SESSION["username"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*)
     FROM notifications
     WHERE username = ?
       AND status = 'unread'
       AND created_at >= NOW() - INTERVAL 48 HOUR"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $unreadCount);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    "SELECT 
        n.notification_id,
        n.type,
        n.message,
        n.status,
        n.created_at,
        n.related_transaction_id,
        o.title,
        t.cook_username
     FROM notifications n
     LEFT JOIN transactions t
        ON t.transaction_id = n.related_transaction_id
     LEFT JOIN offers o
        ON o.offer_id = n.related_offer_id
     WHERE n.username = ?
       AND n.created_at >= NOW() - INTERVAL 48 HOUR
     ORDER BY n.notification_id DESC"
);

if(!$stmt){
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn),
        "notifications" => [],
        "unread_count" => $unreadCount
    ]);
    dbdisconn($conn);
    exit();
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$notifications = [];

while($row = mysqli_fetch_assoc($result)){
    $notifications[] = [
        "notification_id" => $row["notification_id"],
        "type" => $row["type"],
        "message" => htmlspecialchars($row["message"]),
        "status" => $row["status"],
        "created_at" => $row["created_at"],

        "transaction_id" => $row["related_transaction_id"],
        "title" => htmlspecialchars($row["title"] ?? ""),
        "cook_username" => htmlspecialchars($row["cook_username"] ?? "")
    ];
}

mysqli_stmt_close($stmt);
dbdisconn($conn);

echo json_encode([
    "success" => true,
    "unread_count" => $unreadCount,
    "notifications" => $notifications
]);