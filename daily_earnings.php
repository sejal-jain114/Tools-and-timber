<?php
@include 'config.php'; // Database connection

// === BACKEND (AJAX FETCH) ===
if (isset($_GET['fetch']) && $_GET['fetch'] == '1') {

    // Daily Earnings
    $dailyQuery = "
        SELECT DATE(order_date) AS order_day, SUM(price_total) AS total_earnings
        FROM orders
        GROUP BY DATE(order_date)
        ORDER BY order_day DESC
        LIMIT 7
    ";
    $dailyResult = mysqli_query($conn, $dailyQuery);
    $dailyEarnings = [];
    while ($row = mysqli_fetch_assoc($dailyResult)) {
        $dailyEarnings[] = $row;
    }

    // Weekly Earnings
    $weeklyQuery = "
        SELECT YEARWEEK(order_date, 1) AS week, 
               CONCAT(DATE_FORMAT(MIN(order_date), '%d %b'), ' - ', DATE_FORMAT(MAX(order_date), '%d %b')) AS week_range,
               SUM(price_total) AS total_earnings
        FROM orders
        GROUP BY YEARWEEK(order_date, 1)
        ORDER BY week DESC
        LIMIT 4
    ";
    $weeklyResult = mysqli_query($conn, $weeklyQuery);
    $weeklyEarnings = [];
    while ($row = mysqli_fetch_assoc($weeklyResult)) {
        $weeklyEarnings[] = $row;
    }

    // Monthly Earnings
    $monthlyQuery = "
        SELECT DATE_FORMAT(order_date, '%M %Y') AS month,
               SUM(price_total) AS total_earnings
        FROM orders
        GROUP BY YEAR(order_date), MONTH(order_date)
        ORDER BY YEAR(order_date) DESC, MONTH(order_date) DESC
        LIMIT 6
    ";
    $monthlyResult = mysqli_query($conn, $monthlyQuery);
    $monthlyEarnings = [];
    while ($row = mysqli_fetch_assoc($monthlyResult)) {
        $monthlyEarnings[] = $row;
    }

    // Total Earnings
    $totalQuery = "SELECT SUM(price_total) AS total FROM orders";
    $totalResult = mysqli_query($conn, $totalQuery);
    $totalEarnings = mysqli_fetch_assoc($totalResult)['total'] ?? 0;

    echo json_encode([
        'daily' => $dailyEarnings,
        'weekly' => $weeklyEarnings,
        'monthly' => $monthlyEarnings,
        'total' => $totalEarnings
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Earnings Dashboard</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #d9e5f8ff 0%, #c2e9fb 100%);
        margin: 0;
        padding: 0;
    }

    /* ===== HEADER ===== */
    header {
        background-color: #f0f0f0;
        padding: 12px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
         position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
    }
    .logo {
        font-size: 22px;
        font-weight: bold;
        color: #333;
        letter-spacing: 1px;
    }
    nav a {
        text-decoration: none;
        color: #000000ff;
        margin-left: 25px;
        font-weight: 600;
        transition: color 0.3s ease;
 
    }
    nav a:hover {
        color: #a6c1efff;
    }

    /* ===== DASHBOARD ===== */
    .dashboard {
        width: 85%;
        max-width: 900px;
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        margin: 40px auto;
        animation: fadeIn 0.8s ease;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }
    h1 {
        text-align: center;
        background: linear-gradient(90deg, #2575fc, #6a11cb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 28px;
        margin-bottom: 20px;
    }
    .total-box {
        text-align: center;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: white;
        font-size: 20px;
        font-weight: bold;
        border-radius: 10px;
        padding: 10px 0;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    th, td {
        padding: 12px 14px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }
    th {
        background: #f5f6fa;
        color: #333;
        font-weight: 600;
    }
    tr:hover {
        background: #f0f8ff;
    }
    .section-title {
        margin-top: 30px;
        margin-bottom: 10px;
        font-weight: 600;
        color: #444;
        font-size: 18px;
    }
</style>
</head>
<body>

<header>
    <nav>
        <a href="furniture.php"> Home</a>
        <a href="admin_dashboard.php"> Dashboard</a>
        <a href="logout.php"> Logout</a>
    </nav>
</header>

<div class="dashboard">
    <h1>📊 Earnings Dashboard</h1>
    <div class="total-box">Total Earnings: ₹<span id="total"></span></div>

    <div class="section-title">Daily Earnings</div>
    <table id="daily-table">
        <thead>
            <tr><th>Date</th><th>Daily Earnings (₹)</th></tr>
        </thead>
        <tbody><tr><td colspan="2">Loading...</td></tr></tbody>
    </table>

    <div class="section-title">Weekly Earnings</div>
    <table id="weekly-table">
        <thead>
            <tr><th>Week Range</th><th>Weekly Earnings (₹)</th></tr>
        </thead>
        <tbody><tr><td colspan="2">Loading...</td></tr></tbody>
    </table>

    <div class="section-title">Monthly Earnings</div>
    <table id="monthly-table">
        <thead>
            <tr><th>Month</th><th>Monthly Earnings (₹)</th></tr>
        </thead>
        <tbody><tr><td colspan="2">Loading...</td></tr></tbody>
    </table>
</div>

<script>
fetch('daily_earnings.php?fetch=1')
    .then(res => res.json())
    .then(data => {
        document.getElementById('total').textContent = parseFloat(data.total).toFixed(2);

        const dailyBody = document.querySelector('#daily-table tbody');
        dailyBody.innerHTML = data.daily.length ? '' : '<tr><td colspan="2">No data</td></tr>';
        data.daily.forEach(row => {
            dailyBody.innerHTML += `<tr><td>${row.order_day}</td><td>₹${parseFloat(row.total_earnings).toFixed(2)}</td></tr>`;
        });

        const weeklyBody = document.querySelector('#weekly-table tbody');
        weeklyBody.innerHTML = data.weekly.length ? '' : '<tr><td colspan="2">No data</td></tr>';
        data.weekly.forEach(row => {
            weeklyBody.innerHTML += `<tr><td>${row.week_range}</td><td>₹${parseFloat(row.total_earnings).toFixed(2)}</td></tr>`;
        });

        const monthlyBody = document.querySelector('#monthly-table tbody');
        monthlyBody.innerHTML = data.monthly.length ? '' : '<tr><td colspan="2">No data</td></tr>';
        data.monthly.forEach(row => {
            monthlyBody.innerHTML += `<tr><td>${row.month}</td><td>₹${parseFloat(row.total_earnings).toFixed(2)}</td></tr>`;
        });
    })
    .catch(err => console.error('Error:', err));
</script>

</body>
</html>
