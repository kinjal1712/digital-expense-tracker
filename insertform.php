<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    /* Labels */
    #insertform label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
        color: #333;
    }

    /* Inputs, selects */
    #insertform input[type="text"],
    #insertform input[type="number"],
    #insertform input[type="date"],
    #insertform select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }
        #insertform .radio-group {
            display: flex;
            gap: 20px; 
            margin-top: 5px;
            flex-wrap: wrap; }

        #insertform .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px; 
            margin: 0;
            font-weight: normal;
        }
        #insertform input[type="radio"] {
            accent-color: #3e2723;
            cursor: pointer;
            width: 16px;
            height: 16px;
        }

    #insertform button { 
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
    #insertform button:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }
</style>
<script>
    $today = date('Y-m-d');
    if ($Date > $today) {
    die("❌ Error: Future dates are not allowed.");
}

</script>
</head>
<body>
    <form id="insertform" method="post">
    <label>Date:</label>
    <input type="date" name="Date" max="<?php echo date('Y-m-d'); ?>" required><br>

    <label>Category:</label>
    <input type="text" name="Category" placeholder="Enter category" required><br>

    <label>Amount:</label>
    <input type="number" name="Amount" placeholder="Enter amount" required><br>

    <label>Method:</label>
    <select name="method" required>
        <option value="">--Select--</option>
        <option value="Cash">Cash</option>
        <option value="UPI">UPI</option>
        <option value="Cheque">Cheque</option>
    </select><br>

   <label>Recurring:</label>
    <div class="radio-group">
        <label><input type="radio" name="recurring" value="1"> Yes</label>
        <label><input type="radio" name="recurring" value="0"> No</label>
    </div>
    <button type="submit">Insert Income</button><br>
</form>
</body>
</html> 