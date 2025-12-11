<!DOCTYPE html>
<html>
<head>
    <title>Expense Data</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="style.css">

    <style>
        .section-navbar {
            background-color: #3e2723;
            text-align: center;
            padding: 15px 0;
        }
        .section-navbar a {
            color: white;
            text-decoration: none;
            margin: 0 20px;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s;
        }
        .section-navbar a:hover { color: #ffccbc; }
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
            background: linear-gradient(to right, #ffe0b2, #ffccbc);
        }
        .main-content {
            display: flex;
            justify-content: center;
            padding: 5rem;
            background: linear-gradient(to right, #ffe0b2, #ffccbc);
        }
        .form-container {
            background: #fff3e0;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 90%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .form-section input, 
        .form-section select {
            width: 80%;
            padding: 8px;
            margin-bottom: 10px;
        }
        .form-section button {
            background-color: #3e2723;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-section button:hover { background-color: #5d4037; }
        h2 i { margin-right: 10px; color: #3e2723; }
        input[type="radio"] { transform: scale(1.5); margin-right: 8px; }
        input::placeholder { color: black; }
        .table-section { overflow-x: auto; }
        .table-section table {
            width: 100%;
            border-collapse: collapse;
        }
        .table-section th, 
        .table-section td {
            padding: 8px;
            border: 1px solid #3e2723;
            text-align: center;
        }
        .table-section th {
            background-color: #3e2723;
            color: white;
        }
    </style>
</head>

<?php include('main.html'); ?>

<body>

    <div class="section-navbar">
        <a href="income.php">Income</a>
        <a href="expense1.php">Expense</a>
    </div>

    <section class="main-content">
       <div class="form-container">
            <!-- Left: form -->
            <div class="form-section">
                <h2><i class="fa-solid fa-money-bill"></i> Expense Form</h2><br><br>
                <?php include("e_insertform.php"); ?>
            </div>

            <!-- Right: table -->
            <div class="table-section">
                <h2><i class="fa-solid fa-table"></i> Expense Records</h2><br><br>
                 <form method="POST" action="">
                    <input type="date" name="p1" placeholder="Search by Date" value="<?php echo isset($_POST['p1']) ? $_POST['p1'] : ''; ?>">
                    <button type="submit" name="search">Search</button>
                </form>

                <div id="expenseTable">
                    <?php include("fetchin2.php"); ?>
                </div>
            </div>
        </div>
    </section>

<script>
$(document).ready(function () {
    // prevent future date selection
    const dateInput = document.querySelector("#e_insertform input[name='Date']");
    if (dateInput) {
        const today = new Date().toISOString().split("T")[0];
        dateInput.setAttribute("max", today);

        $("#e_insertform").on("submit", function (e) {
            if (dateInput.value > today) {
                e.preventDefault();
                Swal.fire({
                    icon: "error",
                    title: "Invalid Date",
                    text: "❌ Future dates are not allowed."
                });
                return false;
            }
        });
    }

    // Insert Expense
    $("#e_insertform").submit(function (e) {
        e.preventDefault();
        $.post("e_insertdata.php", $(this).serialize(), function(response) {
            response = response.trim();
            if (response === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Expense Added!',
                    text: 'Your expense details have been submitted successfully.',
                    confirmButtonColor: '#3e2723'
                }).then(() => {
                    $("#expenseTable").load("fetchin2.php");
                    $("#e_insertform")[0].reset();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Insert Failed',
                    text: response
                });
            }
        });
    });

    // Delete Expense
    $(document).on("click", ".delete-btn", function() {
        let id = $(this).data("id");
        let row = $(this).closest("tr");

        if (confirm("Are you sure you want to delete this record?")) {
            $.post("e_delete.php", { id: id }, function(response) {
                if (response.trim() === "success") {
                    row.fadeOut(500, function() {
                        $(this).remove();
                    });
                } else {
                    alert("Error deleting record!");
                }
            });
        }
    });
});
</script>

 <div class="footer">
        <?php include('main2.html'); ?>
    </div>
</body>
</html>
