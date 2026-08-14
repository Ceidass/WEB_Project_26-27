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

    /* Παίρνουμε στοιχεία transaction + offer και τα κλειδώνουμε */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            transactions.offer_id,
            transactions.cook_username,
            transactions.receiver_username,
            transactions.status,
            offers.title
         FROM transactions
         INNER JOIN offers
            ON offers.offer_id = transactions.offer_id
         WHERE transactions.transaction_id = ?
           AND transactions.receiver_username = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $username
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $offerId,
        $cookUsername,
        $receiverUsername,
        $transactionStatus,
        $offerTitle
    );

    $found = mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);

    if(!$found){
        throw new Exception("Δεν βρέθηκε το αίτημα.");
    }

    if(
        $transactionStatus !== "open" &&
        $transactionStatus !== "pending"
    ){
        throw new Exception("Δεν επιτρέπεται ακύρωση αυτού του αιτήματος.");
    }

    /* Ακύρωση transaction */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE transactions
         SET status = 'canceled'
         WHERE transaction_id = ?
           AND receiver_username = ?
           AND status IN ('open', 'pending')"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $username
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){

        mysqli_stmt_close($stmt);

        throw new Exception("Δεν βρέθηκε ενεργό αίτημα για ακύρωση.");
    }

    mysqli_stmt_close($stmt);

    /*
        Αν το αίτημα ήταν open:
        η μερίδα ήταν μόνο δεσμευμένη, άρα αποδεσμεύεται.

        Αν ήταν pending:
        ο μάγειρας το είχε ήδη αποδεχθεί και η available_portions
        έχει ήδη μειωθεί, άρα ΔΕΝ πειράζουμε reserved_portions.
    */

    if($transactionStatus === "open"){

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
    }

    /* Δημιουργία notification για τον μάγειρα */

    $message =
        "Ο χρήστης @" .
        $receiverUsername .
        " ακύρωσε το αίτημα για την προσφορά \"" .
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

    echo json_encode([
        "success" => true,
        "message" => "Το αίτημα ακυρώθηκε."
    ]);

}catch(Exception $e){

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);