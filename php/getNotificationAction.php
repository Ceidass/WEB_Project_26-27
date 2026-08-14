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

$notificationId = intval($_POST["notification_id"] ?? 0);

if($notificationId <= 0){

    echo json_encode([
        "success" => false,
        "message" => "Μη έγκυρη ειδοποίηση."
    ]);

    dbdisconn($conn);
    exit();
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        notifications.type,
        notifications.actor_username,
        notifications.related_transaction_id,

        transactions.status,
        transactions.transaction_id,
        transactions.rating,
        transactions.delivered_at,

        offers.offer_id,
        offers.title,
        offers.status,
        offers.available_portions,
        offers.pickup_time,
        offers.created_at,
        offers.pickup_address,
        offers.pickup_lat,
        offers.pickup_lng

     FROM notifications

     LEFT JOIN transactions
        ON transactions.transaction_id = notifications.related_transaction_id

     LEFT JOIN offers
        ON offers.offer_id = notifications.related_offer_id

     WHERE notifications.notification_id = ?
       AND notifications.username = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $notificationId,
    $username
);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $notificationType,
    $actorUsername,
    $relatedTransactionId,

    $transactionStatus,
    $transactionId,
    $transactionRating,
    $deliveredAt,

    $offerId,
    $offerTitle,
    $offerStatus,
    $availablePortions,
    $pickupTime,
    $offerCreatedAt,
    $pickupAddress,
    $pickupLat,
    $pickupLng
);

$found = mysqli_stmt_fetch($stmt);

mysqli_stmt_close($stmt);

if(!$found){

    echo json_encode([
        "success" => false,
        "message" => "Η ειδοποίηση δεν βρέθηκε."
    ]);

    dbdisconn($conn);
    exit();
}


/* Ακύρωση αίτησης */

if($notificationType === "transaction_canceled"){

    echo json_encode([
        "success" => true,
        "action" => "show_canceled_message",
        "actor_username" => $actorUsername,
        "offer_title" => $offerTitle
    ]);

    dbdisconn($conn);
    exit();
}


/* Νέο αίτημα προς μάγειρα */

if($notificationType === "transaction_open"){

    if(
        $transactionStatus === "open" &&
        $offerStatus === "active" &&
        intval($availablePortions) > 0
    ){

        echo json_encode([
            "success" => true,
            "action" => "open_request_decision",
            "transaction_id" => $transactionId,
            "actor_username" => $actorUsername,
            "offer_title" => $offerTitle
        ]);

        dbdisconn($conn);
        exit();
    }

    if($transactionStatus === "canceled"){

        echo json_encode([
            "success" => true,
            "action" => "show_canceled_message",
            "actor_username" => $actorUsername,
            "offer_title" => $offerTitle
        ]);

        dbdisconn($conn);
        exit();
    }
}


/* Αποδοχή αίτησης από μάγειρα */

if($notificationType === "transaction_accepted"){

    if(
    $transactionStatus === "pending" &&
    strtotime($offerCreatedAt) > time() - 48 * 60 * 60
    ){

        echo json_encode([
            "success" => true,
            "action" => "enter_confirmation_code",
            "transaction_id" => $transactionId,
            "offer_title" => $offerTitle,
            "pickup_time" => $pickupTime,
            "pickup_address" => $pickupAddress,
            "pickup_lat" => $pickupLat,
            "pickup_lng" => $pickupLng
        ]);

        dbdisconn($conn);
        exit();
    }
}


/* Ολοκληρωμένη συναλλαγή προς βαθμολόγηση */

if($notificationType === "transaction_done"){

    if($transactionStatus === "done"){

        echo json_encode([
            "success" => true,
            "action" => "open_rating_form",
            "transaction_id" => $transactionId,
            "offer_title" => $offerTitle,
            "actor_username" => $actorUsername
        ]);

        dbdisconn($conn);
        exit();
    }
}


/* Υπενθύμιση βαθμολόγησης */

if($notificationType === "rating_reminder"){

    if(
        $transactionStatus === "done" &&
        $transactionRating === null &&
        $deliveredAt !== null &&
        strtotime($deliveredAt) <= time() - 24 * 60 * 60 &&
        strtotime($deliveredAt) >= time() - 48 * 60 * 60
    ){

        echo json_encode([
            "success" => true,
            "action" => "open_rating_form",
            "transaction_id" => $transactionId,
            "offer_title" => $offerTitle,
            "actor_username" => $actorUsername
        ]);

        dbdisconn($conn);
        exit();
    }
}


/* General notifications προς το παρόν δεν ανοίγουν κάτι */

if($notificationType === "general"){

    echo json_encode([
        "success" => false,
        "message" => "Αυτή η ειδοποίηση δεν έχει κάποια ενέργεια."
    ]);

    dbdisconn($conn);
    exit();
}


echo json_encode([
    "success" => false,
    "message" => "Αυτή η ειδοποίηση δεν είναι πλέον ενεργή."
]);

dbdisconn($conn);