<?php
include("conn.php");
$result = mysqli_query($conn, "SELECT * FROM income");
?>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Category</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Recurring</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['Id'] ?></td>
            <td><?= $row['Date'] ?></td>
            <td><?= $row['Category'] ?></td>
            <td><?= $row['Amount'] ?></td>
            <td><?= $row['method'] ?></td>
            <td><?= $row['recurring'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
