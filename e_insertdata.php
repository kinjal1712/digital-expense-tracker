<?php
include("conn.php");  

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date      = $_POST['Date'] ?? '';
    $category  = $_POST['Category'] ?? '';
    $amount    = $_POST['Amount'] ?? '';
    $method    = $_POST['method'] ?? '';
    $recurring = $_POST['recurring'] ? 1 : 0;

    $sql = "INSERT INTO expense (Date, Category, Amount, method, recurring) 
    VALUES ('$date', '$category', '$amount', '$method', '$recurring')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>


