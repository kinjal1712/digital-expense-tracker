<?php
include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id       = intval($_POST['Id']);
    $Date     = $_POST['Date'];
    $Category = $_POST['Category'];
    $Amount   = $_POST['Amount'];
    $method   = $_POST['method'];
    $recurring = isset($_POST['recurring']) ? 1 : 0;

    $sql = "UPDATE expense 
    SET Date='$Date', 
        Category='$Category', 
        Amount='$Amount',
        method='$method', 
        recurring='$recurring' 
    WHERE Id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: expense1.php?msg=Record updated successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
