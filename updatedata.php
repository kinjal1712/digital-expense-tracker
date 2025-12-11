<?php
include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $date = $_POST['Date'];
    $category = $_POST['Category'];
    $amount = $_POST['Amount'];
    $method = $_POST['method'];
    $recurring = isset($_POST['recurring']) ? 1 : 0;

    $sql = "UPDATE income 
            SET Date='$date', 
                Category='$category', 
                Amount='$amount', 
                method='$method', 
                recurring='$recurring'
            WHERE Id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: income.php?msg=Record updated successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
