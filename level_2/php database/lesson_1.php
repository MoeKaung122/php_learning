<?php
$servername = "localhost";
$username = "root";
$password = "";

$connection = new mysqli($servername, $username, $password);




//finish


//check 

if ($connection->connect_error) {
    dir('Connection failed:' . $connection->connect_error);
} else {
    echo 'Connection successfully';
}
