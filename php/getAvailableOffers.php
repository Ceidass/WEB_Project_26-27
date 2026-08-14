<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION["username"])){

    echo json_encode([
        "success" => false,
        "offers" => []
    ]);

    exit();
}

include "db.php";

$conn = dbconn();

$username = $_SESSION["username"];
//Free the session so it does not block the rest of the app flow
session_write_close();

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        offers.offer_id,
        offers.title,
        offers.portions,
        offers.reserved_portions,
        offers.available_portions,
        offers.notes,
        offers.allergens,
        offers.photo AS food_photo,
        offers.pickup_address,
        offers.pickup_time,
        offers.pickup_lat,
        offers.pickup_lng,
        offers.status,
        users.username,
        users.fullname,
        users.tel,
        users.email,
        users.photo AS user_photo,
        transactions.transaction_id,
        transactions.status AS transaction_status,

        CASE
            WHEN transactions.transaction_id IS NOT NULL THEN 1
            ELSE 0
        END AS user_has_active_request

    FROM offers
    INNER JOIN users
        ON offers.username = users.username
    LEFT JOIN transactions
        ON transactions.offer_id = offers.offer_id
    AND transactions.receiver_username = ?
    AND transactions.status IN ('open', 'pending')
    WHERE offers.status != 'deleted'
    AND offers.created_at >= NOW() - INTERVAL 48 HOUR
    AND offers.username != ?
    ORDER BY offers.created_at DESC"
);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $username,
    $username
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$offers = [];

while($row = mysqli_fetch_assoc($result)){

    $offers[] = [
        "user_has_active_request" => (bool)$row["user_has_active_request"],
        "offer_id" => $row["offer_id"],
        "title" => htmlspecialchars($row["title"]),
        "portions" => $row["portions"],
        "available_portions" => $row["available_portions"],
        "reserved_portions" => $row["reserved_portions"],
        "status" => $row["status"],

        "notes" => htmlspecialchars($row["notes"]),
        "pickup_lat" => $row["pickup_lat"],
        "pickup_lng" => $row["pickup_lng"],
        "allergens" => htmlspecialchars($row["allergens"]),
        "food_photo" => $row["food_photo"],
        "pickup_address" => htmlspecialchars($row["pickup_address"]),
        "pickup_time" => $row["pickup_time"],

        "username" => htmlspecialchars($row["username"]),
        "fullname" => htmlspecialchars($row["fullname"]),
        "tel" => htmlspecialchars($row["tel"]),
        "email" => htmlspecialchars($row["email"]),
        "user_photo" => $row["user_photo"],

        "my_transaction_id" => $row["transaction_id"],
        "my_transaction_status" => $row["transaction_status"]
    ];
}

mysqli_stmt_close($stmt);
dbdisconn($conn);

echo json_encode([
    "success" => true,
    "offers" => $offers
]);