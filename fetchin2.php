<?php
include("conn.php");

// Build query depending on search
if (isset($_POST['search']) && !empty($_POST['p1'])) {
    $p1 = $_POST['p1'];
    $sql = "SELECT * FROM expense WHERE Date = '$p1'";
} else {
    $sql = "SELECT * FROM expense";
}

$result = mysqli_query($conn, $sql);
?>

<div style="overflow-x:auto;">  
<table class="table table-bordered table-striped text-center mt-3" id="fetchTable">
    <thead class="table-dark">
        <tr>
            <th>Id</th>
            <th>Date</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Expense Method</th>
            <th>Recurring</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php   
        if ($result && mysqli_num_rows($result) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $r = $row['Id'];
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['Date']; ?></td>
            <td><?php echo $row['Category']; ?></td>
            <td><?php echo $row['Amount']; ?></td>
            <td><?php echo $row['method']; ?></td>
            <td><?php echo ($row['recurring'] == 1 ? 'Yes' : 'No'); ?></td>
            <td>
                <a href="e_updateform.php?id=<?php echo $r; ?>" 
                   class="btn btn-sm" style="background-color:#5d4037;color:white;">Update</a>
            </td>
            <td>
                <button style="background-color:#5d4037;color:white;" 
                        class="btn btn-sm delete-btn" data-id="<?php echo $r; ?>">Delete</button>
            </td>
        </tr>
        <?php
                $i++;
            }
        } else {
            echo "<tr><td colspan='8'>No records found</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
