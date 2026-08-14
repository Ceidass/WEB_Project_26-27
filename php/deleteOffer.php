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
//Free the session so it does not block the rest of the app flow
session_write_close();

$offerId = intval($_POST["offer_id"] ?? 0);

if($offerId <= 0){

    echo json_encode([
        "success" => false,
        "message" => "Μη έγκυρη προσφορά."
    ]);

    dbdisconn($conn);
    exit();
}

/* 1. Βρίσκουμε πρώτα τη φωτογραφία της προσφοράς */

$stmt = mysqli_prepare(
    $conn,
    "SELECT photo
     FROM offers
     WHERE offer_id = ?
       AND username = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $offerId,
    $username
);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $photo
);

mysqli_stmt_fetch($stmt);

mysqli_stmt_close($stmt);

/* 2. Διαγράφουμε την προσφορά από τη βάση */

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM offers
     WHERE offer_id = ?
       AND username = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $offerId,
    $username
);

mysqli_stmt_execute($stmt);

$deletedRows = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);

dbdisconn($conn);

/* 3. Αν διαγράφηκε η προσφορά, διαγράφουμε και τη φωτογραφία */

if($deletedRows > 0){

    if(
        !empty($photo)
        &&
        $photo !== "photos/offers/default.jpg"
    ){

        $photoFile =
        __DIR__ . "/../" . $photo;

        if(file_exists($photoFile)){

            unlink($photoFile);
        }
    }

    echo json_encode([
        "success" => true
    ]);
}
else{

    echo json_encode([
        "success" => false,
        "message" => "Δεν βρέθηκε προσφορά για διαγραφή."
    ]);
}