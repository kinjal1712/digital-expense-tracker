<?php
include("conn.php");
include("main.html");

$income_sql = "SELECT SUM(Amount) AS total_income FROM income";
$income_res = mysqli_query($conn, $income_sql);
$income_row = mysqli_fetch_assoc($income_res);
$total_income = $income_row['total_income'] ?? 0;

$expense_sql = "SELECT SUM(Amount) AS total_expense FROM expense";
$expense_res = mysqli_query($conn, $expense_sql);
$expense_row = mysqli_fetch_assoc($expense_res);
$total_expense = $expense_row['total_expense'] ?? 0;

$total_saving = $total_income - $total_expense;

$income_sql = "SELECT DATE(Date) AS day, SUM(Amount) AS total_income 
               FROM income GROUP BY DATE(Date) ORDER BY day";
$income_res = mysqli_query($conn, $income_sql);
$income_data = [];
while ($row = mysqli_fetch_assoc($income_res)) {
    $income_data[$row['day']] = $row['total_income'];
}

$expense_sql = "SELECT DATE(Date) AS day, SUM(Amount) AS total_expense 
                FROM expense GROUP BY DATE(Date) ORDER BY day";
$expense_res = mysqli_query($conn, $expense_sql);
$expense_data = [];
while ($row = mysqli_fetch_assoc($expense_res)) {
    $expense_data[$row['day']] = $row['total_expense'];
}

$days = array_unique(array_merge(array_keys($income_data), array_keys($expense_data)));
sort($days);

$daily = [];
foreach ($days as $d) {
    $inc = $income_data[$d] ?? 0;
    $exp = $expense_data[$d] ?? 0;
    $sav = $inc - $exp;
    $daily[] = ['day' => $d, 'income' => $inc, 'expense' => $exp, 'saving' => $sav];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Summary & Daily Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <style>
        body{
           background: linear-gradient(to right, #ffe0b2, #ffccbc);
        }
        .container {
            background-color: #61433eff;
            font-family: Arial, sans-serif;
            color:white
        }
        .card h3 {
            font-weight: bold;
            bor
        }
        canvas {
            max-width: 500px;
            margin: auto;
        }
        thead.t1 {
            background-color: #6d4c41;
            color: white;
        }

    </style>
</head>
<body>

<div class="container mt-4 summary-container">
    <div class="row text-center">
        <div class="col-md-4 mb-3 mt-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-success">Income</h5>
                    <h3>₹<?php echo number_format($total_income, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3 mt-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-danger">Expense</h5>
                    <h3>₹<?php echo number_format($total_expense, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3 mt-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">Saving</h5>
                    <h3>₹<?php echo number_format($total_saving, 2); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
                <canvas id="pieChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <h4 class="text-center mb-3">Daily Income / Expense / Saving</h4>
            <table class="table table-bordered text-center">
                <thead class="t1">
                    <tr>
                        <th>Date</th>
                        <th>Income (₹)</th>
                        <th>Expense (₹)</th>
                        <th>Saving (₹)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($daily as $row): ?>
                    <tr>
                        <td><?= $row['day'] ?></td>
                        <td><?= number_format($row['income'], 2) ?></td>
                        <td><?= number_format($row['expense'], 2) ?></td>
                        <td><?= number_format($row['saving'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<br>
<br>

<?php include("main2.html"); ?>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Income', 'Expense', 'Saving'],
        datasets: [{
            data: [<?php echo $total_income; ?>, <?php echo $total_expense; ?>, <?php echo $total_saving; ?>],
            backgroundColor: ['#4caf50', '#f44336', '#2196f3']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            datalabels: {
                formatter: (value, ctx) => {
                    let sum = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                    return ((value / sum) * 100).toFixed(1) + "%";
                },
                color: "#fff",
                font: { weight: 'bold', size: 14 }
            }
        }
    },
    plugins: [ChartDataLabels]
});
</script>
</body>
</html>
