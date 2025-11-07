<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}
if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}
if (isset($_SESSION["contact"])) {
    $contact = $_SESSION["contact"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}if (isset($_SESSION["address"])) {
    $address = $_SESSION["address"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}if (isset($_SESSION["city"])) {
    $city = $_SESSION["city"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}if (isset($_SESSION["state"])) {
    $state = $_SESSION["state"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}
// Handle logout
if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: furniture.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4caf50;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body> 
    <h2>Personal Details</h2>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $username; ?>" readonly>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $email; ?>" readonly>

        <label for="contact">Contact:</label>
        <input type="tel" name="contact" value="<?php echo $contact; ?>" required>

        <label for="address">Address:</label>
        <input type="text" name="address" value="<?php echo $address; ?>" required>

        <label for="city">City:</label>
        <input type="text" name="city" value="<?php echo $city; ?>" required>

        <label for="state">State:</label>
        <input type="text" name="state" value="<?php echo $state; ?>" required>

        <a href ="furniture.php"><input type="submit" value="back"></a>
       
    </script>
</body>
</html>