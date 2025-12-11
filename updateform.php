<?php
include("conn.php");

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM income WHERE Id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Record not found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Income</title>
      <style>
    body
    {
        background-color: bisque;
    }
    #updateform label {
        font-weight: bold;
        display: block;
        font-size: xx-large;
        margin-right: 43%;
        margin-top: 10px;
        color: #333;
    }

    /* Inputs, selects */
    #updateform input[type="text"],
    #updateform input[type="number"],
    #updateform input[type="date"],
    #updateform select {
        width: 50%;
        padding: 8px;
        height: 50px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }
        #updateform .radio-group {
            display: flex;
            gap: 20px; 
            margin-top: 5px;
            flex-wrap: wrap; }

        #updateform .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px; 
            margin: 0;
            font-weight: normal;
        }
        #updateform input[type="radio"] {
            accent-color: #3e2723;
            cursor: pointer;
            width: 10px;
            height: 16px;
        }

    #updateform button { 
        margin-top: 15px;
        width: 50%;
        padding: 15px;
        background: #3e2723;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    #updateform button:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }
    </style>
    
</head>
<body>
    <center>
    <fieldset style="border: 2px solid black; width: 60%; margin-top: 50px; background-color: #fff0e1;">
    <legend> <h2>Update Income</h2>
    <p>you can update your income from here</p></legend>
    <form method="post" action="updatedata.php" id="updateform">
        <input type="hidden" name="id" value="<?php echo $row['Id']; ?>">

        <label style="margin-right: 49%;">Date:</label>
        <input type="date" name="Date" value="<?php echo $row['Date']; ?>" max="<?php echo date('Y-m-d'); ?>" required><br><br>

        <label>Category:</label>
        <input type="text" name="Category" value="<?php echo $row['Category']; ?>" required><br><br>

        <label>Amount:</label>
        <input type="number" name="Amount" value="<?php echo $row['Amount']; ?>" required><br><br>

        <label>Method:</label>
        <input type="text" name="method" value="<?php echo $row['method']; ?>" required><br><br>

        <label>Recurring:</label>
        <input type="checkbox" name="recurring" value="1" <?php if ($row['recurring'] == 1) echo "checked"; ?>>
        <br><br>

        <button type="submit">Update</button>
    </form>
    </fieldset>
</center>
</body>
</html>
