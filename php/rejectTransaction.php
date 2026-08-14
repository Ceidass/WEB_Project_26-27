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

$cookUsername = $_SESSION["username"];

session_write_close();

$transactionId = intval($_POST["transaction_id"] ?? 0);

if($transactionId <= 0){

    echo json_encode([
        "success" => false,
        "message" => "Μη έγκυρο αίτημα."
    ]);

    dbdisconn($conn);
    exit();
}

mysqli_begin_transaction($conn);

try{

    /* Βρίσκουμε και κλειδώνουμε το transaction και την προσφορά */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            transactions.offer_id,
            transactions.receiver_username,
            transactions.status,
            offers.title
         FROM transactions
         INNER JOIN offers
            ON offers.offer_id = transactions.offer_id
         WHERE transactions.transaction_id = ?
           AND transactions.cook_username = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $cookUsername
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $offerId,
        $receiverUsername,
        $transactionStatus,
        $offerTitle
    );

    $found = mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);

    if(!$found){
        throw new Exception("Δεν βρέθηκε το αίτημα.");
    }

    if($transactionStatus !== "open"){
        throw new Exception("Μπορείς να απορρίψεις μόνο ανοιχτά αιτήματα.");
    }

    /* Ακύρωση transaction */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE transactions
         SET status = 'canceled'
         WHERE transaction_id = ?
           AND cook_username = ?
           AND status = 'open'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $cookUsername
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){

        mysqli_stmt_close($stmt);

        throw new Exception("Η απόρριψη απέτυχε.");
    }

    mysqli_stmt_close($stmt);

    /* Αποδέσμευση μίας μερίδας */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE offers
         SET reserved_portions = GREATEST(reserved_portions - 1, 0)
         WHERE offer_id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $offerId
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    /* Notification στον χρήστη που έκανε το αίτημα */

    $message =
        "Ο χρήστης @" .
        $cookUsername .
        " απέρριψε την πρότασή σας για την προσφορά \"" .
        $offerTitle .
        "\".";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO notifications
         (
            username,
            actor_username,
            type,
            message,
            related_transaction_id,
            related_offer_id
         )
         VALUES
         (?, ?, 'transaction_canceled', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $receiverUsername,
        $cookUsername,
        $message,
        $transactionId,
        $offerId
    );

    if(!mysqli_stmt_execute($stmt)){

        $error = mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);

        throw new Exception($error);
    }

    mysqli_stmt_close($stmt);

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Το αίτημα απορρίφθηκε."
    ]);

}catch(Exception $e){

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);