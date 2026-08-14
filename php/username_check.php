<?php
include "db.php";

$conn = dbconn(); //Create connection with DataBase

$usr = strtolower($_GET['usr']);
$quest = "SELECT username FROM users";
$result = mysqli_query($conn, $quest);


while($row = mysqli_fetch_assoc($result))
    $temp[] = $row;

$user = new \stdClass();

foreach($temp as $value){
    if($value['username'] != $usr){
        $user->exists = false;
    }else{
        $user->exists = true;
        break;
    }
}

$check = json_encode($user);

echo $check;

dbdisconn($conn); //Close connection with DataBase

?>
