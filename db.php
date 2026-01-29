<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "notes";
$con = new mysqli($server, $username, $password, $database);
if (!$con) {
    echo "no";
}
?>