<?php

$host = "127.0.0.1";
$dbUser = "root";
$dbPass = "";
$dbName = "universityDB";

$dbConn = mysqli_connect($host, $dbUser, $dbPass);

if (!$dbConn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($dbConn, $dbName);

?>