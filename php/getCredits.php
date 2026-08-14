<?php

session_start();
header("Content-Type: application/json");

if(!isset($_SESSION["username"])){
    echo json_encode([
        "success" => false,
        "credits" => 0
    ]);
    exit();
}

include "db.php";

$conn = dbconn();

$username = $_SESSION["username"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT credits
     FROM users
     WHERE username = ?"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $credits);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

dbdisconn($conn);

echo json_encode([
    "success" => true,
    "credits" => $credits
]);