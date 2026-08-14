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

$receiverUsername = $_SESSION["username"];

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

mysqli_begin_transaction($conn);

try{

    /* Βρίσκουμε και κλειδώνουμε την προσφορά */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT username, title, available_portions, reserved_portions, status
         FROM offers
         WHERE offer_id = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "i", $offerId);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $cookUsername,
        $offerTitle,
        $availablePortions,
        $reservedPortions,
        $offerStatus
    );

    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if(!$found){
        throw new Exception("Η προσφορά δεν βρέθηκε.");
    }

    if($cookUsername === $receiverUsername){
        throw new Exception("Δεν μπορείς να ζητήσεις δική σου προσφορά.");
    }

    if($offerStatus !== "active" || $availablePortions <= 0){
        throw new Exception("Η προσφορά δεν είναι διαθέσιμη.");
    }

    if($reservedPortions >= $availablePortions){
        throw new Exception("Όλες οι μερίδες είναι δεσμευμένες.");
    }

    /* Έλεγχος credits */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT credits
         FROM users
         WHERE username = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "s", $receiverUsername);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $receiverCredits);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if($receiverCredits < 1){
        throw new Exception("Δεν έχεις αρκετά credits για να δεσμεύσεις μερίδα.");
    }

    /* Έλεγχος αν υπάρχει ήδη open/pending αίτημα */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT transaction_id
         FROM transactions
         WHERE offer_id = ?
           AND receiver_username = ?
           AND status IN ('open', 'pending')
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $offerId,
        $receiverUsername
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if(mysqli_stmt_num_rows($stmt) > 0){

        mysqli_stmt_close($stmt);

        throw new Exception("Έχεις ήδη στείλει αίτημα για αυτή την προσφορά.");
    }

    mysqli_stmt_close($stmt);

    /* Δημιουργία κωδικού επιβεβαίωσης */

    $confirmationCode = str_pad(
        random_int(0, 9999),
        4,
        "0",
        STR_PAD_LEFT
    );

    $transactionId = null;

    /* Αν υπάρχει παλιό canceled αίτημα, το ξανανοίγουμε */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT transaction_id
         FROM transactions
         WHERE offer_id = ?
           AND receiver_username = ?
           AND status = 'canceled'
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $offerId,
        $receiverUsername
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $oldTransactionId
    );

    $hasCanceled = mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);

    if($hasCanceled){

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE transactions
             SET status = 'open',
                 confirmation_code = ?,
                 rating = NULL,
                 pickup_datetime = NULL,
                 delivered_at = NULL,
                 rated_at = NULL,
                 created_at = CURRENT_TIMESTAMP,
                 updated_at = CURRENT_TIMESTAMP
             WHERE transaction_id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $confirmationCode,
            $oldTransactionId
        );

        if(!mysqli_stmt_execute($stmt)){

            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);

            throw new Exception($error);
        }

        mysqli_stmt_close($stmt);

        $transactionId = $oldTransactionId;

    }else{

        /* Δημιουργία νέου transaction */

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO transactions
             (
                offer_id,
                cook_username,
                receiver_username,
                status,
                rating,
                pickup_datetime,
                confirmation_code
             )
             VALUES
             (?, ?, ?, 'open', NULL, NULL, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $offerId,
            $cookUsername,
            $receiverUsername,
            $confirmationCode
        );

        if(!mysqli_stmt_execute($stmt)){

            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);

            throw new Exception($error);
        }

        mysqli_stmt_close($stmt);

        $transactionId = mysqli_insert_id($conn);
    }

    /* Δέσμευση μίας μερίδας */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE offers
         SET reserved_portions = reserved_portions + 1
         WHERE offer_id = ?
           AND reserved_portions < available_portions
           AND status = 'active'"
    );

    mysqli_stmt_bind_param($stmt, "i", $offerId);
    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){

        mysqli_stmt_close($stmt);

        throw new Exception("Όλες οι μερίδες είναι δεσμευμένες.");
    }

    mysqli_stmt_close($stmt);

    /* Δημιουργία notification */

    $message =
        "Νέο αίτημα για την προσφορά \"" .
        $offerTitle .
        "\" από τον χρήστη @" .
        $receiverUsername .
        ".";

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
         (?, ?, 'transaction_open', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $cookUsername,
        $receiverUsername,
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

    dbdisconn($conn);

    echo json_encode([
        "success" => true,
        "message" => "Το αίτημα στάλθηκε στον μάγειρα.",
        "transaction_id" => $transactionId
    ]);

}catch(Exception $e){

    mysqli_rollback($conn);

    dbdisconn($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}