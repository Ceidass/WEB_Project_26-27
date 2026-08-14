<?php
session_start();

include "db.php";

$conn = dbconn();

$usr = strtolower($_POST["username"]);
$pwd = $_POST["password"];

$stmt = mysqli_prepare($conn, "SELECT pword FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $usr);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $fetched_password);

$result = mysqli_stmt_fetch($stmt);

if($result === false){
    http_response_code(500);
    exit();

}elseif($result == NULL){
    http_response_code(401);
    exit();

}else{
    if($fetched_password == $pwd){
        $_SESSION["username"] = $usr;

        http_response_code(200);
        exit();
    }else{
        http_response_code(401);
        exit();
    }
}

dbdisconn($conn);
?>