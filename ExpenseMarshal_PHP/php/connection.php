<?php
    $server = "localhost";
    $port = "3306";
    $user = "root";
    $pass = "";
    $name_db = "expensemarshal";
    $connection = new mysqli($server, $user, $pass, $name_db);
    if($connection -> connect_error){
        die("There was an error connecting to the Database");
    }
?>