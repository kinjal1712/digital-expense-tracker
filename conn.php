<?php
$conn = mysqli_connect("localhost", "root", "", "det");

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
} else {
    // Optional debug
    // echo "✅ Connected successfully";
}
?>
