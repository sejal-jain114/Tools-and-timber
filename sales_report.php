<?php
@include 'config.php';

// ---- Fetch Monthly Purchase ----
$purchaseQuery = "
    SELECT 
        DATE_FORMAT(purchase_date, '%Y-%m') AS month_key,
        DATE_FORMAT(purchase_date, '%M %Y') AS month_name,
        SUM(total) AS total_purchase
    FROM shop_purchases
    GROUP BY month_key
";
$purchaseData = mysqli_query($conn, $purchaseQuery);

// ---- Fetch Monthly Sales ----
$salesQuery = "
    SELECT 
        DATE_FORMAT(order_date, '%Y-%m') AS month_key,
        DATE_FORMAT(order_date, '%M %Y') AS month_name,
        SUM(price_total) AS total_sales
    FROM orders
    GROUP BY month_key
";
$salesData = mysqli_query($conn, $salesQuery);

// ---- Merge data (month-wise) ----
$data = [];
while ($row = mysqli_fetch_assoc($purchaseData)) {
    $data[$row['month_key']] = [
        'month' => $row['month_name'],
        'purchase' => (float)$row['total_purchase'],
        'sales' => 0
    ];
}
while ($row = mysqli_fetch_assoc($salesData)) {
    if (!isset($data[$row['month_key']])) {
        $data[$row['month_key']] = [
            'month' => $row['month_name'],
            'purchase' => 0,
            'sales' => (float)$row['total_sales']
        ];
    } else {
        $data[$row['month_key']]['sales'] = (float)$row['total_sales'];
    }
}

// ---- Calculate Profit/Loss ----
foreach ($data as $k => $v) {
    $data[$k]['profit'] = $v['sales'] - $v['purchase'];
}

// ---- Save for graph page ----
file_put_contents('monthly_data.json', json_encode($data));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Profit/Loss Report</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(to right, #e3f2fd, #ffffff);
        margin: 0;
        padding: 30px;
    }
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
    .container {
        max-width: 1000px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    h1 {
        text-align: center;
        color: #0277bd;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #0288d1;
        color: white;
    }
    tr:nth-child(even) {
        background: #f1f8e9;
    }
    .profit {
         color: green; font-weight: bold;
         }
    .loss {
         color: red; font-weight: bold;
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
<div class="container">
    <h1>📊 Monthly Profit & Loss Report</h1>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Total Sales (₹)</th>
                <th>Total Purchase (₹)</th>
                <th>Profit/Loss (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($data as $row) {
                $pl_class = $row['profit'] >= 0 ? "profit" : "loss";
                echo "<tr>
                        <td>{$row['month']}</td>
                        <td>".number_format($row['sales'], 2)."</td>
                        <td>".number_format($row['purchase'], 2)."</td>
                        <td class='{$pl_class}'>".number_format($row['profit'], 2)."</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
