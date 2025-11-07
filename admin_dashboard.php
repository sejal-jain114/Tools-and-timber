<?php
session_start();
@include 'config.php';

// ✅ Admin access check
if (!isset($_SESSION['username']) || !isset($_SESSION['password'])
    || $_SESSION['username'] !== 'admin@gmail.com' || $_SESSION['password'] !== '1233') {
    header("Location: login.php");
    exit();
}

// ✅ Function to count table rows
function fetch_count($conn, $table) {
    $q = "SELECT COUNT(*) AS cnt FROM `$table`";
    $res = mysqli_query($conn, $q);
    if (!$res) return 0;
    $row = mysqli_fetch_assoc($res);
    return (int)$row['cnt'];
}

// ✅ Get total counts
$totalCustomers = fetch_count($conn, 'customer');
$totalOrders    = fetch_count($conn, 'orders');
$totalProducts  = fetch_count($conn, 'userdetail');

// ✅ Today's Earnings
$todayDate = date('Y-m-d');
$todayQuery = "SELECT SUM(price_total) AS today_total FROM orders WHERE DATE(order_date) = '$todayDate'";
$todayResult = mysqli_query($conn, $todayQuery);
$todayEarnings = 0;
if ($todayResult && mysqli_num_rows($todayResult) > 0) {
    $todayEarnings = mysqli_fetch_assoc($todayResult)['today_total'] ?? 0;
}

// ✅ Current month profit/loss
$currentMonth = date('m');
$currentYear = date('Y');
$monthName = date('F Y');

// ---- Fetch total purchase of current month ----
$purchaseQuery = "
    SELECT SUM(total) AS total_purchase 
    FROM shop_purchases 
    WHERE MONTH(purchase_date) = '$currentMonth' 
      AND YEAR(purchase_date) = '$currentYear'
";
$purchaseResult = mysqli_query($conn, $purchaseQuery);
$purchaseRow = mysqli_fetch_assoc($purchaseResult);
$totalPurchase = $purchaseRow['total_purchase'] ?? 0;

// ---- Fetch total sales of current month ----
$salesQuery = "
    SELECT SUM(price_total) AS total_sales 
    FROM orders 
    WHERE MONTH(order_date) = '$currentMonth' 
      AND YEAR(order_date) = '$currentYear'
";
$salesResult = mysqli_query($conn, $salesQuery);
$salesRow = mysqli_fetch_assoc($salesResult);
$totalSales = $salesRow['total_sales'] ?? 0;

// ---- Calculate profit/loss ----
$profit = $totalSales - $totalPurchase;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard — Tools 'n' Timber</title>
<link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  :root {
    --bg:#f6f8fb;
    --panel:#ffffff;
    --muted:#6b7280;
    --accent:#2563eb;
    --border:#e6e9ef;
    --card-shadow:0 6px 18px rgba(37,99,235,0.06);
  }
  * { box-sizing:border-box; }
  body {
    margin:0;
    font-family:Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    background:var(--bg);
    color:#111827;
  }

  .wrap { display:flex; min-height:100vh; }

  /* ===== SIDEBAR ===== */
  .sidebar {
    width:240px;
    background:var(--panel);
    border-right:1px solid var(--border);
    padding:28px 18px;
    box-shadow:var(--card-shadow);
  }
  .brand { display:flex; align-items:center; gap:10px; margin-bottom:18px; }
  .brand .logo { font-size:20px; color:var(--accent); font-weight:700; }
  .brand .small { font-size:12px; color:var(--muted); }
  .menu { margin-top:12px; }
  .menu a {
    display:flex; align-items:center; gap:12px;
    padding:10px 12px; border-radius:8px;
    color:#111827; text-decoration:none;
    margin-bottom:8px; transition:all .15s ease;
  }
  .menu a .bx { font-size:18px; color:var(--accent); }
  .menu a:hover { background:#f1f5f9; }
  .menu a.logout { color:#b91c1c; }
  .menu a.logout .bx { color:#b91c1c; }

  /* ===== CONTENT ===== */
  .content { flex:1; padding:28px 32px; }
  header.topbar {
    display:flex; align-items:center;
    justify-content:space-between; gap:16px;
    margin-bottom:22px;
  }
  header.topbar h1 { font-size:20px; margin:0; color:#0f172a; }
  .small-muted { font-size:13px; color:var(--muted); }

  /* ===== SUMMARY CARDS ===== */
  .summary {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
    margin-bottom:30px;
  }
  .card {
    background:linear-gradient(135deg,#eef2ff,#ffffff);
    padding:22px;
    border-radius:16px;
    border:1px solid var(--border);
    box-shadow:0 8px 20px rgba(37,99,235,0.08);
    text-align:center;
    transition:transform .2s ease, box-shadow .2s ease;
  }
  .card:hover {
    transform:translateY(-4px);
    box-shadow:0 10px 25px rgba(37,99,235,0.15);
  }
  .card .num {
    font-size:28px;
    color:var(--accent);
    font-weight:700;
  }
  .card .label {
    font-size:14px;
    color:var(--muted);
    margin-top:6px;
  }

  /* ===== GRAPH SECTION ===== */
  .graph-section {
    background:var(--panel);
    padding:25px;
    border-radius:14px;
    border:1px solid var(--border);
    box-shadow:var(--card-shadow);
    text-align:center;
  }
  h2 {
    margin:0 0 15px 0;
    color:#111827;
  }
  .summary-text {
    margin-bottom:20px;
    font-size:16px;
  }
  .profit { color:green; font-weight:bold; }
  .loss { color:red; font-weight:bold; }
  canvas { max-height:300px; }
</style>
</head>
<body>
<div class="wrap">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
      <div class="logo">Tools 'n' Timber</div>
      <div class="small">Admin</div>
    </div>

    <nav class="menu">
      <a href="admin_dashboard.php"><i class='bx bxs-dashboard'></i><span>Dashboard</span></a>
      <a href="admin1.php"><i class='bx bxs-shopping-bag-alt'></i><span>Add Products</span></a>
      <a href="manageorder.php"><i class='bx bxs-doughnut-chart'></i><span>Manage Orders</span></a>
      <a href="usercontact.php"><i class='bx bxs-message-dots'></i><span>Customer Reviews</span></a>
      <a href="daily_earnings.php"><i class='bx bxs-coin'></i><span>My Earnings</span></a>
      <a href="shop_purchases.php"><i class='bx bxs-box'></i><span>Purchases items</span></a>
      <a href="sales_report.php"><i class='bx bxs-bar-chart-alt-2'></i><span>Monthly Report</span></a>
      <a href="userdetail.php"><i class='bx bxs-group'></i><span>Registered Users</span></a>
      <a href="logout.php" class="logout"><i class='bx bxs-log-out-circle'></i><span>Logout</span></a>
    </nav>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="content">
    <header class="topbar">
      <h1>Dashboard</h1>
      <div class="right small-muted">Signed in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></div>
    </header>

    <!-- ✅ Summary Cards -->
    <section class="summary">
      <div class="card">
        <div class="num"><?php echo $totalOrders; ?></div>
        <div class="label">Total Orders</div>
      </div>

      <div class="card">
        <div class="num"><?php echo $totalCustomers; ?></div>
        <div class="label">Total Customers</div>
      </div>

      <div class="card">
        <div class="num">₹<?php echo number_format($todayEarnings, 2); ?></div>
        <div class="label">Today's Earnings</div>
      </div>
    </section>

    <!-- ✅ Current Month Graph -->
    <section class="graph-section">
      <h2>📊 <?php echo $monthName; ?> Summary</h2>
      <div class="summary-text">
        <p><strong>Total Sales:</strong> ₹<?php echo number_format($totalSales, 2); ?></p>
        <p><strong>Total Purchase:</strong> ₹<?php echo number_format($totalPurchase, 2); ?></p>
        <p><strong>Profit/Loss:</strong> 
            <span class="<?php echo ($profit >= 0) ? 'profit' : 'loss'; ?>">
                ₹<?php echo number_format($profit, 2); ?>
            </span>
        </p>
      </div>
      <canvas id="monthChart"></canvas>
    </section>

  </main>
</div>

<script>
const ctx = document.getElementById('monthChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['<?php echo $monthName; ?>'],
        datasets: [
            {
                label: 'Total Sales (₹)',
                data: [<?php echo $totalSales; ?>],
                backgroundColor: 'rgba(33, 150, 243, 0.7)',
                borderRadius: 10
            },
            {
                label: 'Total Purchase (₹)',
                data: [<?php echo $totalPurchase; ?>],
                backgroundColor: 'rgba(3, 169, 244, 0.7)',
                borderRadius: 10
            },
            {
                label: 'Profit/Loss (₹)',
                data: [<?php echo $profit; ?>],
                backgroundColor: '<?php echo ($profit >= 0) ? "rgba(76,175,80,0.7)" : "rgba(244,67,54,0.7)"; ?>',
                borderRadius: 10
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { 
                display: true, 
                text: 'Current Month: Sales vs Purchase vs Profit/Loss',
                color: '#01579b',
                font: { size: 16, weight: 'bold' }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Amount (₹)' }
            }
        }
    }
});
</script>
</body>
</html>
