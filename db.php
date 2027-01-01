<?php
$servername = "localhost";
$dbuser = 'root';
$dbpass = '';
$dbname = 'event';

$connect = mysqli_connect($servername, $dbuser, $dbpass, $dbname);

if($connect) {
   //echo 'succesful';
}

?>