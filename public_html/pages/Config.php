<?php

$host = getenv('DB_HOST') ?: 'localhost';
$conn=mysqli_connect($host,'bladcoin_amit','abc12','bladcoin_blad') or
  die("Database not connected");

?>