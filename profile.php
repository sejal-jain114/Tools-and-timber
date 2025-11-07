<?php
session_start();
@include 'config.php'; // database connection file

// check if user logged in
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// fetch data from database
$user_query = mysqli_query($conn, "SELECT * FROM customer WHERE username='$username'") or die('query failed');

if(mysqli_num_rows($user_query) > 0){
    $user = mysqli_fetch_assoc($user_query);
    $email = $user['email'];
    $contact = $user['contact'];
    $address = $user['address'];
    $city = $user['city'];
    $state = $user['state'];
} else {
    $email = $contact = $address = $city = $state = '';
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
            background: url(./image/bg1.jpg) no-repeat;
            background-size: cover;
            background-position: center center;
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
            background-color: grey;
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
        button {           
          width: 50%;
          height: 45px;
          background: #1f1e1e;
          border: none;
          outline: none;
          border-radius: 40px;
          box-shadow: 0 0 10px rgba(82, 80, 80, 0.1);
          cursor: pointer;
          color: #ebe4e4;
          margin: 12px;
          font-weight: 700;
         margin-left: 80px;
        }
        button a{
            color:white;
            font-size:15px;
            text-decoration: underline;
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
        
       <button><a href="furniture.php">Back</a></button>
</body>
</html>