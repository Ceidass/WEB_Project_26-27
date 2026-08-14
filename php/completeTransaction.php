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

$transactionId = intval($_POST["transaction_id"] ?? 0);
$code = trim($_POST["confirmation_code"] ?? "");

if($transactionId <= 0 || !preg_match("/^[0-9]{4}$/", $code)){
    echo json_encode([
        "success" => false,
        "message" => "Μη έγκυρος κωδικός."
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
            transactions.cook_username,
            transactions.confirmation_code,
            offers.title
         FROM transactions
         INNER JOIN offers
            ON offers.offer_id = transactions.offer_id
         WHERE transactions.transaction_id = ?
           AND transactions.receiver_username = ?
           AND transactions.status = 'pending'
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $receiverUsername
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $offerId,
        $cookUsername,
        $confirmationCode,
        $offerTitle
    );

    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if(!$found){
        throw new Exception("Η συναλλαγή δεν βρέθηκε ή δεν είναι σε αναμονή.");
    }

    if($confirmationCode !== $code){
        throw new Exception("Λάθος κωδικός επιβεβαίωσης.");
    }

    /* Αφαίρεση 1 credit από τον receiver */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE users
         SET credits = credits - 1
         WHERE username = ?
           AND credits > 0"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $receiverUsername
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Δεν έχετε αρκετούς πόντους.");
    }

    mysqli_stmt_close($stmt);

    /* Προσθήκη 1 credit στον cook */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE users
         SET credits = credits + 1
         WHERE username = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $cookUsername
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Δεν ήταν δυνατή η πίστωση του μάγειρα.");
    }

    mysqli_stmt_close($stmt);

    /* Ολοκλήρωση transaction */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE transactions
         SET status = 'done',
             delivered_at = CURRENT_TIMESTAMP
         WHERE transaction_id = ?
           AND receiver_username = ?
           AND status = 'pending'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $transactionId,
        $receiverUsername
    );

    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Η ολοκλήρωση της συναλλαγής απέτυχε.");
    }

    mysqli_stmt_close($stmt);

    /* Notification στον cook */

    $messageCook =
        "Η παράδοση του φαγητού \"" . $offerTitle .
        "\" έγινε επιτυχώς στον χρήστη @" .
        $receiverUsername .
        ". Σας προστέθηκε ένας πόντος.";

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

    /* Notification στον receiver για rating */

    $messageReceiver =
        "Η παραλαβή του φαγητού \"" . $offerTitle .
        "\" από τον χρήστη @" .
        $cookUsername .
        " ολοκληρώθηκε. Αφαιρέθηκε ένας πόντος.";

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
         (?, ?, 'transaction_done', ?, ?, ?)"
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

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Η παραλαβή ολοκληρώθηκε."
    ]);

} catch(Exception $e){

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);