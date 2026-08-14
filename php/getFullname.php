<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION["username"])){

    echo json_encode([
        "success" => false
    ]);

    exit();
}

include "../php/db.php";

// Connect database
$conn = dbconn();

$username = $_SESSION["username"];
//Free the session so it does not block the rest of the app flow
session_write_close();

$stmt = mysqli_prepare(
    $conn,

    "SELECT fullname
     FROM users
     WHERE username=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $fullname
);

mysqli_stmt_fetch($stmt);

mysqli_stmt_close($stmt);

dbdisconn($conn);


if(!empty($fullname)){

    echo json_encode([
        "success" => true,
        "fullname" => htmlspecialchars($fullname)
    ]);

}
else{

    echo json_encode([
        "success" => false
    ]);
}

?>