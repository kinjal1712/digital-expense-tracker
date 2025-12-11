<?php
include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Date      = $_POST['Date'];
    $Category  = $_POST['Category'];
    $Amount    = $_POST['Amount'];
    $method    = $_POST['method'];
    $recurring = isset($_POST['recurring']) ? 1 : 0; // checkbox or radio handling

    $sql = "INSERT INTO income (Date, Category, Amount, method, recurring) 
            VALUES ('$Date', '$Category', '$Amount', '$method', '$recurring')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>
