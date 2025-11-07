<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $userName = $_POST['userName'];
    $totalAmount = $_POST['totalAmount'];
    $productNames = $_POST['productNames'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $phone = $_POST['phone'];

    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "shopdatabase";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert data into the database
    $sql = "INSERT INTO payments (userName, totalAmount, productNames, address, city, state, phone)
            VALUES ('$userName', '$totalAmount', '$productNames', '$address', '$city', '$state', '$phone')";

    if ($conn->query($sql) === TRUE) {
        echo "Payment details inserted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <!-- Add your head content here... -->
</head>
<style>
    body {
            font-family: 'Arial', sans-serif;
            background: url(./image/bg1.jpg) no-repeat;
    background-size: cover;
    background-position: center center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        form {
            background-color: rgb(169, 157, 157);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 400px;
            max-width: 100%;
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-bottom: 8px;
            /* color: #555; */
            color:black;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: rgb(33, 35, 34);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: rgb(66, 63, 64);
            cursor: pointer;
        }
</style>
<body>




<form action="process_payment.php" method="post">
    <label for="userName">User Name:</label>
    <input type="text" id="userName" name="userName" required><br>

    <label for="totalAmount">Total Amount:</label>
    <input type="text" id="totalAmount" name="totalAmount" readonly><br>

    <label for="productNames">Product Names:</label>
    <input type="text" id="productNames" name="productNames" readonly><br>

    <label for="address">Address:</label>
    <textarea id="address" name="address" required></textarea><br>

    <label for="city">City:</label>
    <input type="text" id="city" name="city" required><br>

    <label for="state">State:</label>
    <input type="text" id="state" name="state" required><br>

    <label for="phone">Phone Number:</label>
    <input type="text" id="phone" name="phone" required><br>

    <input type="submit" value="Proceed to Payment">
</form>

<script>
    // Retrieve values from the URL query parameters
    const urlParams = new URLSearchParams(window.location.search);
    const totalAmount = urlParams.get('total');
    const productNames = urlParams.get('products');

    // Set values in the form fields
    document.getElementById('totalAmount').value = totalAmount;
    document.getElementById('productNames').value = productNames;
</script>

</body>
</html>
