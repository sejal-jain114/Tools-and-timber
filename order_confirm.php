<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 200px;
            padding: 0;
            background-color: aqua;
            text-align: center;
        }

        h1 {
            color: #333;
            font-size:50px;
        }

        p {
            color: #555;
            font-size: 22px;
            margin-bottom: 20px;
        }

        a {
           
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Order Confirmation</h1>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cashOnDelivery'])) {
    echo "<p>Thank you for your order! Your order is confirmed, and you've chosen Cash on Delivery.</p>";
} else {
    header("Location: process_payment.php");
    exit();
}
?>
<a href="product.php">Back to Products</a>

</body>
</html>
