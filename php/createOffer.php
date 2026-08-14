<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION["username"])){

    echo json_encode([
        "success" => false,
        "message" => "Δεν υπάρχει ενεργή σύνδεση."
    ]);

    exit();
}

include "db.php";

$conn = dbconn();

$username = $_SESSION["username"];

$title = trim($_POST["title"] ?? "");
$portions = intval($_POST["portions"] ?? 0);
$availablePortions = $portions;
$notes = trim($_POST["notes"] ?? "");
$pickupAddress = trim($_POST["pickup_address"] ?? "");

$pickupLat = !empty($_POST["pickup_lat"])
    ? floatval($_POST["pickup_lat"])
    : NULL;

$pickupLng = !empty($_POST["pickup_lng"])
    ? floatval($_POST["pickup_lng"])
    : NULL;

$pickupTime = $_POST["pickup_time"] ?? "";

$allergens = "";

if(isset($_POST["allergens"])){
    $allergens = implode(",", $_POST["allergens"]);
}

if(
    empty($title) ||
    $portions <= 0 ||
    empty($pickupAddress) ||
    empty($pickupTime)
){
    echo json_encode([
        "success" => false,
        "message" => "Συμπλήρωσε όλα τα υποχρεωτικά πεδία."
    ]);

    dbdisconn($conn);
    exit();
}

$photoPath = NULL;

/* 1. Δημιουργία προσφοράς χωρίς φωτογραφία */

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO offers
    (
        username,
        title,
        portions,
        available_portions,
        photo,
        notes,
        allergens,
        pickup_address,
        pickup_lat,
        pickup_lng,
        pickup_time
    )
    VALUES
    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

if(!$stmt){
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    dbdisconn($conn);
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "ssiissssdds",
    $username,
    $title,
    $portions,
    $availablePortions,
    $photoPath,
    $notes,
    $allergens,
    $pickupAddress,
    $pickupLat,
    $pickupLng,
    $pickupTime
);

$success = mysqli_stmt_execute($stmt);

if(!$success){
    echo json_encode([
        "success" => false,
        "message" => mysqli_stmt_error($stmt)
    ]);

    mysqli_stmt_close($stmt);
    dbdisconn($conn);
    exit();
}

mysqli_stmt_close($stmt);

$offerId = mysqli_insert_id($conn);

/* 2. Αν υπάρχει φωτογραφία, την αποθηκεύουμε ως username_offerId.ext */

if(
    isset($_FILES["photo"]) &&
    $_FILES["photo"]["error"] === UPLOAD_ERR_OK
){
    $allowedExtensions = ["jpg", "jpeg", "png"];

    $extension = strtolower(
        pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION)
    );

    if(!in_array($extension, $allowedExtensions)){
        echo json_encode([
            "success" => false,
            "message" => "Επιτρέπονται μόνο εικόνες JPG, JPEG ή PNG."
        ]);

        dbdisconn($conn);
        exit();
    }

    $uploadDir = __DIR__ . "/../photos/offers/";

    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    if(!is_writable($uploadDir)){
        echo json_encode([
            "success" => false,
            "message" => "Ο φάκελος photos/offers δεν έχει δικαιώματα εγγραφής."
        ]);

        dbdisconn($conn);
        exit();
    }

    $fileName = $username . "_" . $offerId . "." . $extension;

    $uploadPath = $uploadDir . $fileName;

    if(!move_uploaded_file($_FILES["photo"]["tmp_name"], $uploadPath)){
        echo json_encode([
            "success" => false,
            "message" => "Το αρχείο δεν μπόρεσε να μετακινηθεί στον φάκελο offers."
        ]);

        dbdisconn($conn);
        exit();
    }

    $photoPath = "photos/offers/" . $fileName;

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE offers
         SET photo = ?
         WHERE offer_id = ?
           AND username = ?"
    );

    if(!$stmt){
        echo json_encode([
            "success" => false,
            "message" => mysqli_error($conn)
        ]);

        dbdisconn($conn);
        exit();
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $photoPath,
        $offerId,
        $username
    );

    $photoUpdated = mysqli_stmt_execute($stmt);

    if(!$photoUpdated){
        echo json_encode([
            "success" => false,
            "message" => mysqli_stmt_error($stmt)
        ]);

        mysqli_stmt_close($stmt);
        dbdisconn($conn);
        exit();
    }

    mysqli_stmt_close($stmt);
}


dbdisconn($conn);

echo json_encode([
    "success" => true
]);