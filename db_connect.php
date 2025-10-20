<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_event";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function close_db_connection($conn) {
    $conn->close();
}
?>