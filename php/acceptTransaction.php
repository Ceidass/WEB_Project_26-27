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

try {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            transactions.offer_id,
            transactions.receiver_username,
            transactions.confirmation_code,
            offers.title,
            offers.pickup_time,
            offers.pickup_address,
            offers.status,
            offers.available_portions,
            offers.reserved_portions
         FROM transactions
         INNER JOIN offers
            ON offers.offer_id = transactions.offer_id
         WHERE transactions.transaction_id = ?
           AND transactions.cook_username = ?
           AND transactions.status = 'open'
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
        $confirmationCode,
        $offerTitle,
        $pickupTime,
        $pickupAddress,
        $offerStatus,
        $availablePortions,
        $reservedPortions
    );

    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if(!$found || $offerStatus !== "active"){
        throw new Exception("Το αίτημα δεν είναι διαθέσιμο.");
    }

    if($availablePortions <= 0){
        throw new Exception("Δεν υπάρχουν διαθέσιμες μερίδες.");
    }

    if($reservedPortions <= 0){
        throw new Exception("Δεν υπάρχει δεσμευμένη μερίδα για αυτό το αίτημα.");
    }

    /*
        Με την αποδοχή:
        - το αίτημα γίνεται pending
        - μία μερίδα φεύγει από τις διαθέσιμες
        - μία μερίδα φεύγει από τις δεσμευμένες
    */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE transactions
         SET status = 'pending',
             pickup_datetime = ?
         WHERE transaction_id = ?
           AND cook_username = ?
           AND status = 'open'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $pickupTime,
        $transactionId,
        $cookUsername
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Η αποδοχή απέτυχε.");
    }

    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE offers
         SET available_portions = available_portions - 1,
             reserved_portions = GREATEST(reserved_portions - 1, 0)
         WHERE offer_id = ?
           AND available_portions > 0
           AND reserved_portions > 0
           AND status = 'active'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $offerId
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Η ενημέρωση των μερίδων απέτυχε.");
    }

    mysqli_stmt_close($stmt);

    /*
        Αν μετά την αποδοχή οι διαθέσιμες μερίδες έγιναν 0,
        η προσφορά γίνεται inactive.
    */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE offers
         SET status = 'inactive'
         WHERE offer_id = ?
           AND available_portions <= 0
           AND status = 'active'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $offerId
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    /* Notification στον receiver */

    $messageReceiver =
        "Ο χρήστης @" . $cookUsername .
        " αποδέχθηκε την πρότασή σας για \"" . $offerTitle .
        "\". Παραλαβή στις " . $pickupTime .
        " στο σημείο " . $pickupAddress . ".";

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
         (?, ?, 'transaction_accepted', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $receiverUsername,
        $cookUsername,
        $messageReceiver,
        $transactionId,
        $offerId
    );

    if(!mysqli_stmt_execute($stmt)){
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new Exception($error);
    }

    mysqli_stmt_close($stmt);

    /* General notification στον cook με τον κωδικό */

    $messageCook =
        "Αποδεχθήκατε το αίτημα για \"" . $offerTitle .
        "\". Ο κωδικός επιβεβαίωσης είναι: " . $confirmationCode . ".";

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
         (?, ?, 'general', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $cookUsername,
        $receiverUsername,
        $messageCook,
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
        "message" => "Το αίτημα έγινε αποδεκτό."
    ]);

} catch(Exception $e){

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);