<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">


    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fefefe;
        }

        .section-navbar {
      background-color: #3e2723;
            padding: 15px 0;
            text-align: center;
        }

        .section-navbar a {
            color: white;
            text-decoration: none;
            margin: 0 20px;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s;
        }

        .section-navbar a:hover {
            color: #ffccbc;
        }

        .main-content {
            text-align: center;
            padding: 60px 20px;
        }

        .main-content img {
            width: 600px;
            height: 450px;
            margin-bottom: 20px;
        }

        .main-content h2 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include('main.html'); ?>

    <div class="section-navbar">
        <a href="income.php">Income</a>
        <a href="expense.php">Expense</a>
    </div>

    <!-- Main Content -->
    <section class="main-content">
        <img src="imgr.png" alt="Record Page Image" />
        <h2>Where your money goes, you'll know.</h2>
    </section>
</body>
<?php include('main2.html'); ?>
</html>
