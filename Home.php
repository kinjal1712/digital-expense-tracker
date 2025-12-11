<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="style.css">
  <title>Digital Expense Tracker Home Page</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <?php
    include("main.html");
  ?>
  <style>
    .main-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 5rem;
  padding: 5rem 5rem;
  background: linear-gradient(to right, #ffe0b2, #ffccbc);
}

.text-content {
  text-align: center;
  margin-left: 190px;
}

.text-content h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
}

.text-content p {
  font-size: 1.1rem;
  line-height: 1.6;
  max-width: 600px;
}

.image-container img {
  width: 300px;
  height: 300px;
  object-fit: cover;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
  display: block;
  margin: 0 auto;
}

   .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
      padding: 3rem 2rem;
      background-color: #fff3e0;
    }

    .card {
      background: #fff;
      padding: 1.5rem;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .card h3 {
      margin-bottom: 0.5rem;
      font-size: 1.2rem;
    }
  </style>
</head>
<body>

 <section class="main-content">
  <div class="text-content">
    <h2>Take Control of Your Spending</h2>
    <p>Use our expense tracker to plan budgets, analyze habits, and save money with ease. Simple, fast, and smart tracking at your fingertips.</p>
  </div>

  <div class="image-container">
    <img src="img1.jpg" alt="Finance Illustration">
  </div>
</section>
  <section class="card-container">
    <div class="card">
      <h3>Budget Planner</h3>
      <p>Set budgets for categories and stick to them with alerts and insights.</p>
    </div>
    <div class="card">
      <h3>Secure Data</h3>
      <p>Your financial data is encrypted and securely stored for your peace of mind.</p>
    </div>
    <div class="card">
      <h3>Insightful Reports</h3>
      <p>View visual reports and analytics that help you make better decisions.</p>
    </div>
  </section>
</body>
<?php
  include("main2.html");
?>
</html>
