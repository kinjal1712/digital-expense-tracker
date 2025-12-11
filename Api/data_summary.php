<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php"; // DB connection

$response = [
    "income" => 0,
    "expense" => 0,
    "saving" => 0,
    "daily" => []
];

// ===== Total Income =====
$sql_income = "SELECT SUM(Amount) as total_income FROM income";
$res_income = $conn->query($sql_income);
if ($row = $res_income->fetch_assoc()) {
    $response["income"] = (float)$row["total_income"];
}

// ===== Total Expense =====
$sql_expense = "SELECT SUM(Amount) as total_expense FROM expense";
$res_expense = $conn->query($sql_expense);
if ($row = $res_expense->fetch_assoc()) {
    $response["expense"] = (float)$row["total_expense"];
}

// ===== Saving =====
$response["saving"] = $response["income"] - $response["expense"];

// ===== Daily Summary (Income, Expense, Saving) =====
$sql_daily = "
    SELECT d.Date,
           IFNULL(i.total_income,0) as Income,
           IFNULL(e.total_expense,0) as Expense,
           (IFNULL(i.total_income,0) - IFNULL(e.total_expense,0)) as Saving
    FROM (
        SELECT Date FROM income
        UNION 
        SELECT Date FROM expense
    ) d
    LEFT JOIN (
        SELECT Date, SUM(Amount) as total_income 
        FROM income GROUP BY Date
    ) i ON d.Date = i.Date
    LEFT JOIN (
        SELECT Date, SUM(Amount) as total_expense 
        FROM expense GROUP BY Date
    ) e ON d.Date = e.Date
    ORDER BY d.Date ASC
";

$res_daily = $conn->query($sql_daily);
$daily = [];
while ($row = $res_daily->fetch_assoc()) {
    $daily[] = [
        "Date" => $row["Date"],
        "Income" => (float)$row["Income"],
        "Expense" => (float)$row["Expense"],
        "Saving" => (float)$row["Saving"]
    ];
}
$response["daily"] = $daily;

// ===== Output JSON =====
echo json_encode($response);
?>
