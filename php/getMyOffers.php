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
        offer_id,
        title,
        portions,
        available_portions,
        reserved_portions,
        notes,
        allergens,
        photo,
        pickup_address,
        pickup_time,
        pickup_lat,
        pickup_lng,
        status,
        created_at
    FROM offers
    WHERE username = ?
      AND status = 'active'
      AND created_at >= NOW() - INTERVAL 48 HOUR
    ORDER BY created_at DESC"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$offers = [];

while($row = mysqli_fetch_assoc($result)){

    $offers[] = [
        "offer_id" => $row["offer_id"],
        "title" => htmlspecialchars($row["title"]),

        "portions" => $row["portions"],
        "available_portions" => $row["available_portions"],
        "reserved_portions" => $row["reserved_portions"],

        "notes" => htmlspecialchars($row["notes"]),
        "allergens" => htmlspecialchars($row["allergens"]),

        "photo" => $row["photo"],

        "pickup_address" => htmlspecialchars($row["pickup_address"]),
        "pickup_time" => $row["pickup_time"],
        "pickup_lat" => $row["pickup_lat"],
        "pickup_lng" => $row["pickup_lng"],

        "status" => $row["status"],

        "created_at" => $row["created_at"]
    ];
}

mysqli_stmt_close($stmt);

dbdisconn($conn);

echo json_encode([
    "success" => true,
    "offers" => $offers
]);