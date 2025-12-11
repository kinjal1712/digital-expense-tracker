<?php
include("conn.php");

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM expense WHERE Id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
