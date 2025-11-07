<?php
@include 'config.php'; // Database connection include

// ==== Insert Purchase Record ====
if (isset($_POST['add_purchase'])) {
    $purchase_date = $_POST['purchase_date'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // Calculate total
    $total = $quantity * $price;

    if ($purchase_date && $item_name && $quantity && $price) {
        $insert = mysqli_query($conn, "INSERT INTO shop_purchases (purchase_date, item_name, quantity, price, total)
                                       VALUES ('$purchase_date', '$item_name', '$quantity', '$price', '$total')");
        if ($insert) {
            $msg = "✅ Purchase added successfully!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "⚠️ Please fill all fields!";
    }
}

// ==== Fetch All Purchases ====
$purchases = mysqli_query($conn, "SELECT * FROM shop_purchases ORDER BY purchase_date DESC");

// ==== Monthly Summary ====
$monthly_summary = mysqli_query($conn, "
    SELECT 
        DATE_FORMAT(purchase_date, '%M %Y') AS month_name, 
        SUM(total) AS total_amount
    FROM shop_purchases
    GROUP BY DATE_FORMAT(purchase_date, '%Y-%m')
    ORDER BY MIN(purchase_date) DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop Purchase Records</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(to right, #e0f7fa, #ffffff);
        margin: 0;
        padding: 40px;
        display: flex;
        justify-content: center;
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
    nav a:hover {
        color: #a6c1efff;
    }
    .container {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        width: 90%;
        max-width: 950px;
        padding: 25px;
    }
    h1 {
        text-align: center;
        color: #2b98d8ff;
        margin-bottom: 25px;
    }
    form {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }
    form input[type="text"],
    form input[type="number"],
    form input[type="date"] {
        padding: 10px;
        border: 1px solid #b0bec5;
        border-radius: 8px;
        width: 100%;
        transition: 0.3s;
    }
    form input:focus {
        border-color: #4c7f9cff;
        outline: none;
        box-shadow: 0 0 5px #81d4fa;
    }
    form button {
        grid-column: span 2;
        background: #4d7a92ff;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    form button:hover {
        background: #0277bd;
    }
    .msg {
        text-align: center;
        margin-bottom: 10px;
        color: #01579b;
        font-weight: bold;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    th {
        background: #0288d1;
        color: white;
    }
    tr:hover {
        background: #e1f5fe;
    }
    .total-box {
        text-align: right;
        margin-top: 15px;
        font-size: 18px;
        font-weight: bold;
        color: #01579b;
    }
    .monthly-summary {
        margin-top: 35px;
        border-top: 2px solid #0288d1;
        padding-top: 15px;
    }
    .monthly-summary h2 {
        color: #01579b;
        margin-bottom: 10px;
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
    <h1>🧾 Shop Purchase Records</h1>
    <?php if (isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <!-- Purchase Form -->
    <form method="POST">
        <input type="date" name="purchase_date" required>
        <input type="text" name="item_name" placeholder="Item Name" required>
        <input type="number" name="quantity" placeholder="Quantity" required min="1" step="1">
        <input type="number" name="price" placeholder="Price per item (₹)" required step="0.01" min="0">
        <button type="submit" name="add_purchase">Add Purchase</button>
    </form>

    <!-- Purchase Table -->
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            if (mysqli_num_rows($purchases) > 0) {
                while ($row = mysqli_fetch_assoc($purchases)) {
                    echo "<tr>
                            <td>{$row['purchase_date']}</td>
                            <td>{$row['item_name']}</td>
                            <td>{$row['quantity']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['total']}</td>
                        </tr>";
                    $grand_total += $row['total'];
                }
            } else {
                echo "<tr><td colspan='5'>No purchase records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="total-box">
        💰 Total Spent: ₹<?php echo number_format($grand_total, 2); ?>
    </div>

    <!-- Monthly Summary -->
    <div class="monthly-summary">
        <h2>📅 Monthly Purchase Summary</h2>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Spent (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($monthly_summary) > 0) {
                    while ($m = mysqli_fetch_assoc($monthly_summary)) {
                        echo "<tr>
                                <td>{$m['month_name']}</td>
                                <td>".number_format($m['total_amount'], 2)."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No monthly data available.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
