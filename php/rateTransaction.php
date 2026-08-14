<?php

session_start();
header("Content-Type: application/json");

if(!isset($_SESSION["username"])){
    echo json_encode(["success" => false, "message" => "Δεν υπάρχει ενεργή σύνδεση."]);
    exit();
}

include "db.php";

$conn = dbconn();

$receiverUsername = $_SESSION["username"];
$transactionId = intval($_POST["transaction_id"] ?? 0);
$rating = intval($_POST["rating"] ?? 0);

if($transactionId <= 0 || $rating < 1 || $rating > 5){
    echo json_encode(["success" => false, "message" => "Μη έγκυρη βαθμολογία."]);
    dbdisconn($conn);
    exit();
}

mysqli_begin_transaction($conn);

try {
    $stmt = mysqli_prepare($conn, "
        SELECT 
            t.transaction_id,
            t.cook_username,
            t.receiver_username,
            t.status,
            t.rating,
            t.delivered_at,
            o.offer_id,
            o.title
        FROM transactions t
        JOIN offers o ON o.offer_id = t.offer_id
        WHERE t.transaction_id = ?
          AND t.receiver_username = ?
        FOR UPDATE
    ");

    mysqli_stmt_bind_param($stmt, "is", $transactionId, $receiverUsername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $transaction = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if(!$transaction){
        throw new Exception("Η συναλλαγή δεν βρέθηκε.");
    }

    if($transaction["status"] !== "done" || $transaction["rating"] !== null){
        throw new Exception("Η συναλλαγή δεν μπορεί να βαθμολογηθεί.");
    }

    if($transaction["delivered_at"] === null){
        throw new Exception("Δεν έχει δηλωθεί παραλαβή.");
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE transactions
        SET rating = ?,
            status = 'rated',
            rated_at = NOW()
        WHERE transaction_id = ?
          AND receiver_username = ?
          AND status = 'done'
          AND rating IS NULL
          AND delivered_at >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
    ");

    mysqli_stmt_bind_param($stmt, "iis", $rating, $transactionId, $receiverUsername);
    mysqli_stmt_execute($stmt);

    if(mysqli_stmt_affected_rows($stmt) !== 1){
        mysqli_stmt_close($stmt);
        throw new Exception("Έχει λήξει το χρονικό όριο βαθμολόγησης.");
    }

    mysqli_stmt_close($stmt);

    $bonusCredits = ($rating >= 4) ? 1 : 0;

    if($bonusCredits > 0){
        $stmt = mysqli_prepare($conn, "
            UPDATE users
            SET credits = credits + ?
            WHERE username = ?
        ");

        mysqli_stmt_bind_param($stmt, "is", $bonusCredits, $transaction["cook_username"]);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    $message = "Ο χρήστης @" . $receiverUsername .
               " βαθμολόγησε το " . $transaction["title"] .
               " με " . $rating . " αστέρια.";

    if($bonusCredits > 0){
        $message .= " Σας πιστώθηκαν " . $bonusCredits . " πόντοι.";
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO notifications (
            username,
            actor_username,
            type,
            message,
            related_transaction_id,
            related_offer_id
        )
        VALUES (?, ?, 'transaction_rated', ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $transaction["cook_username"],
        $receiverUsername,
        $message,
        $transactionId,
        $transaction["offer_id"]
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Η βαθμολογία καταχωρήθηκε."
    ]);

} catch(Exception $e){
    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

dbdisconn($conn);