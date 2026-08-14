<?php
define("SERVERNAME" , "localhost");
define("USERNAME" , "root");
define("PASSWORD" , "");
define("DBNAME" , "project");

function dbconn(){

    //Create connection
    //$connection = mysqli_connect($sr, $us, $ps, $db);
    $connection = mysqli_connect("localhost", "root", "", "project");

    //Check connection
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    return $connection;
}

function dbdisconn($connection){
    mysqli_close($connection);
}

?>