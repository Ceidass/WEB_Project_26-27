<?php
session_start();

// Check for active session
if(!isset($_SESSION["username"])){
    http_response_code(401);
    exit();
}

include "db.php";

$conn = dbconn();

$usr = $_SESSION["username"];
//Free the session so it does not block the rest of the app flow
session_write_close();

// Check if a photo was sent
if(!isset($_FILES["photo"])){
    http_response_code(400);
    exit();
}

$file = $_FILES["photo"];

// Check upload errors
if($file["error"] != UPLOAD_ERR_OK){
    http_response_code(500);
    exit();
}

// Allow only JPG/JPEG extension
$extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

if($extension != "jpg" && $extension != "jpeg"){
    http_response_code(415);
    exit();
}

// Check real MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$type = $finfo->file($file["tmp_name"]);

if($type != "image/jpeg"){
    http_response_code(415);
    exit();
}

// Save as username.jpg
$path = realpath(__DIR__ . "/../photos/profile/") . DIRECTORY_SEPARATOR . $usr . ".jpg";

if(!move_uploaded_file($file["tmp_name"], $path)){
    http_response_code(500);
    exit();
}

// Save photo path to database
$dbPath = "photos/profile/" . $usr . ".jpg";

$stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET photo=? WHERE username=?"
);

mysqli_stmt_bind_param($stmt, "ss", $dbPath, $usr);

if(!mysqli_stmt_execute($stmt)){
    http_response_code(500);
    exit();
}

mysqli_stmt_close($stmt);
dbdisconn($conn);

http_response_code(200);
exit();
?>