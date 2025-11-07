<?php
@include 'config.php';

// Fetching data from the database
$order_query = mysqli_query($conn, "SELECT * FROM `orders`");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <!-- Add your CSS styles here -->
    <style>
           table {
            border-collapse: collapse;
            width: 100%;
            margin-top:10px;
        }
        h2{
            font-size:40px;
            color:black;
        }
        
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        
        th {
            background-color:grey; 
            color: white; 
        }

        tr:nth-child(even) {
            background-color: #ADD8E6; 
        }

        tr:nth-child(odd) {
            background-color: lightyellow; 
        }
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

header  {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 6px;
}
h2{
    text-align:center;
}
nav {
    background-color: #eee;
    padding: 1em;
}

nav ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
}

nav li {
    display: inline;
    margin-right: 10px;
    padding:30px;
}

nav a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
}

main {
    padding: 20px;
}
       
    </style>
</head>
<body>
<header>
        <h1>Order Detail</h1>
    </header>

    <nav>
        <ul>
            <li><a href="furniture.php">Home</a></li>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Name</th>
                    <th>Number</th>
                    <th>Email</th>
                    <th>Method</th>
                    <th>Flat</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Pin Code</th>
                    <th>Total Products</th>
                    <th>Price Total</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Displaying Data in Admin Page
                if(mysqli_num_rows($order_query) > 0){
                    while($order = mysqli_fetch_assoc($order_query)){
                        echo "<tr>";
                        echo "<td>".$order['id']."</td>";
                        echo "<td>".$order['name']."</td>";
                        echo "<td>".$order['number']."</td>";
                        echo "<td>".$order['email']."</td>";
                        echo "<td>".$order['method']."</td>";
                        echo "<td>".$order['flat']."</td>";
                        echo "<td>".$order['city']."</td>";
                        echo "<td>".$order['state']."</td>";
                        echo "<td>".$order['pin_code']."</td>";
                        echo "<td>".$order['total_products']."</td>";
                        echo "<td>₹".$order['price_total']."</td>";
                        echo "<td>".$order['order_date']."</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='12'>No orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Close database connection
mysqli_close($conn);
?>
