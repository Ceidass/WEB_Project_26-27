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
session_write_close();

$offerId = intval($_POST["offer_id"] ?? 0);
$title = trim($_POST["title"] ?? "");
$newPortions = intval($_POST["portions"] ?? 0);
$notes = trim($_POST["notes"] ?? "");
$pickupAddress = trim($_POST["pickup_address"] ?? "");
$pickupTime = $_POST["pickup_time"] ?? "";

$pickupLat = !empty($_POST["pickup_lat"])
    ? floatval($_POST["pickup_lat"])
    : NULL;

$pickupLng = !empty($_POST["pickup_lng"])
    ? floatval($_POST["pickup_lng"])
    : NULL;

$allergens = "";

if(isset($_POST["allergens"])){
    $allergens = implode(",", $_POST["allergens"]);
}

if(
    $offerId <= 0 ||
    empty($title) ||
    $newPortions <= 0 ||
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

mysqli_begin_transaction($conn);

try {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT portions, available_portions, reserved_portions, status
         FROM offers
         WHERE offer_id = ?
           AND username = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "is", $offerId, $username);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $oldPortions,
        $oldAvailablePortions,
        $reservedPortions,
        $status
    );

    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if(!$found || $status !== "active"){
        throw new Exception("Η προσφορά δεν είναι διαθέσιμη για επεξεργασία.");
    }

    $acceptedPortions =
        $oldPortions - $oldAvailablePortions;

    $newAvailablePortions =
        $newPortions - $acceptedPortions;

    if($newAvailablePortions < $reservedPortions){
        throw new Exception(
            "Οι μερίδες δεν μπορούν να είναι λιγότερες από τις ήδη δεσμευμένες."
        );
    }

    $newStatus =
        $newAvailablePortions <= 0 ? "inactive" : "active";

    $photoPath = null;
    $hasNewPhoto = false;

    if(
        isset($_FILES["photo"]) &&
        $_FILES["photo"]["error"] === UPLOAD_ERR_OK
    ){
        $allowedExtensions = ["jpg", "jpeg", "png"];

        $extension = strtolower(
            pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION)
        );

        if(!in_array($extension, $allowedExtensions)){
            throw new Exception("Επιτρέπονται μόνο εικόνες JPG, JPEG ή PNG.");
        }

        $uploadDir = __DIR__ . "/../photos/offers/";

        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0777, true);
        }

        if(!is_writable($uploadDir)){
            throw new Exception(
                "Ο φάκελος photos/offers δεν έχει δικαιώματα εγγραφής."
            );
        }

        $fileName =
            $username . "_" . $offerId . "." . $extension;

        $uploadPath =
            $uploadDir . $fileName;

        if(!move_uploaded_file($_FILES["photo"]["tmp_name"], $uploadPath)){
            throw new Exception(
                "Το αρχείο δεν μπόρεσε να μετακινηθεί στον φάκελο offers."
            );
        }

        $photoPath =
            "photos/offers/" . $fileName;

        $hasNewPhoto = true;
    }

    if($hasNewPhoto){

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE offers
             SET title = ?,
                 portions = ?,
                 available_portions = ?,
                 photo = ?,
                 notes = ?,
                 allergens = ?,
                 pickup_address = ?,
                 pickup_lat = ?,
                 pickup_lng = ?,
                 pickup_time = ?,
                 status = ?
             WHERE offer_id = ?
               AND username = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "siissssddssis",
            $title,
            $newPortions,
            $newAvailablePortions,
            $photoPath,
            $notes,
            $allergens,
            $pickupAddress,
            $pickupLat,
            $pickupLng,
            $pickupTime,
            $newStatus,
            $offerId,
            $username
        );

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE offers
             SET title = ?,
                 portions = ?,
                 available_portions = ?,
                 notes = ?,
                 allergens = ?,
                 pickup_address = ?,
                 pickup_lat = ?,
                 pickup_lng = ?,
                 pickup_time = ?,
                 status = ?
             WHERE offer_id = ?
               AND username = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "siisssddssis",
            $title,
            $newPortions,
            $newAvailablePortions,
            $notes,
            $allergens,
            $pickupAddress,
            $pickupLat,
            $pickupLng,
            $pickupTime,
            $newStatus,
            $offerId,
            $username
        );
    }

    if(!mysqli_stmt_execute($stmt)){
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new Exception($error);
    }

    mysqli_stmt_close($stmt);

    mysqli_commit($conn);

    echo json_encode([
        "success" => true
    ]);

} catch(Exception $e){

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);