<?php
$servername = getenv('DB_HOST') ?: 'localhost';
$dbuser = getenv('DB_USER') ?: 'root';
$dbpass = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'event';

$connect = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if($connect) {
   //echo 'succesful';
}

?>