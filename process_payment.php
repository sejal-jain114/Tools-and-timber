<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = $_POST['userName'];
    $totalAmount = $_POST['totalAmount'];
    $productNames = $_POST['productNames'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $phone = $_POST['phone'];

    // Database connection 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "shopdatabase";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert data into the database
    $sql = "INSERT INTO payments (userName, totalAmount, productNames, address, city, state, phone)
            VALUES ('$userName', '$totalAmount', '$productNames', '$address', '$city', '$state', '$phone')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Payment details inserted successfully!')</script>";

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Process</title>
</head>
<style>
     body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color:aqua;
            text-align: center;
        }

        form {
            max-width: 400px;
            margin: 5px auto;
            padding: 20px;
            background-color: grey;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            margin-top:300px;
            background-color: rgb(169, 157, 157);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1{
            padding:25px;
        }


        input[type="submit"] {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
</style>
<body>
<form action="order_confirm.php" method="post">
    <h1>Payment Process</h1>
    <input type="submit" name="cashOnDelivery" value="Cash on Delivery">
</form>
</body>
</html>
