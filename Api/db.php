<?php
$host = "localhost";
$user = "root";     // default WAMP
$pass = "";         // default WAMP
$db   = "det";      // your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
