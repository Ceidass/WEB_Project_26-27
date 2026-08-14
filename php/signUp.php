<?php
include "db.php";

$conn = dbconn();

$usr = strtolower($_POST["username"]);
$fname = $_POST["fullname"];
$tel = $_POST["tel"];
$email = strtolower($_POST["email"]);
$pwd = $_POST["password"];

$quest = "INSERT INTO users(username, fullname, tel, email, pword)
          VALUES ('$usr', '$fname', '$tel', '$email', '$pwd')";

$result = mysqli_query($conn, $quest);

if($result){
    http_response_code(201);
}else{
    http_response_code(500);
    echo mysqli_error($conn);
}

dbdisconn($conn);
?>