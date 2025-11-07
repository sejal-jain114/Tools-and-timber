<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="login.css">
</head>
<style>
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url(./image/bg1.jpg) no-repeat;
    background-size: cover;
    background-position: center center;
}
.wrapper{
    width: 420px;
    background: grey;
    border:2px solid rgba(7, 4, 4, 0.2);
    backdrop-filter: blur(20px);
    box-shadow: 0 0 10px rgba(0, 0, 0, .2);
    color: black;
    border-radius: 10px;
    padding: 30px 40px;
}
.wrapper h1{
    font-size: 36px;
    text-align: center;
    
}
.wrapper .input-box{
    width: 100%;
    height: 60px;
    position: relative;
    margin-top: 20px;
}

.input-box input{
    
    width: 100%;
    height: 100%;
    background: transparent;
    border: none;
    outline: none;
    border: 2px solid rgba(15, 12, 12, 0.2);
    border-radius: 40px;
    font-size: 16px;
    color: black;
    padding: 20px 40px 20px 20px;
}
.input-box input::placeholder{
    color: black;

}
.wrapper .remember-forgot{
    
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin: 15px 5px 15px;
}
.remember-forgot label input{
accent-color:rgb(167, 35, 35);
margin-right: 3px;
}

.wrapper .btn{
    
    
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
.remember-forgot a {
    
    color: black;
    
}
.remember-forgot a:hover{
    text-decoration: underline;
    color: red;
}
.wrapper .register-link{
    font-size: 14.5px;
    text-align: center;
    margin: 20px 0 15px;

}
.register-link  a{
    
    color: #181212;
   
    font-weight: 600;
    text-align: center;
   

}
.register-link  a:hover{
    text-decoration: underline;
    color: blue;
}
</style>
<body>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "shopdatabase";
    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirm = $_POST["confirm"];
        $checkEmailQuery = "SELECT * FROM customer WHERE email = '$email'";
        $result = $conn->query($checkEmailQuery);
        if ($result->num_rows > 0) {
            echo "<script>alert('This email is already registered. Please use a different email.')</script>";
        } elseif ($password !== $confirm) {
            echo "<script>alert('Password and confirm password do not match.')</script>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertQuery = "INSERT INTO customer (username, email, password) VALUES ('$username', '$email', '$hashedPassword')";
            if ($conn->query($insertQuery) === TRUE) {
                echo "<script>
                        alert('Registration successful. Click OK to proceed to login.');
                        window.location.href = 'formm.php';
                      </script>";   
                     exit();
                } else {
                echo "Error: " . $insertQuery . "<br>" . $conn->error;
            }
        }
    }
    $conn->close();
    ?>
    <div class="wrapper">
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
    <h1>REGISTER</h1>
    <div class="input-box">
      <input type="text" name="username" placeholder="Username" required>
    </div>
    <div class="input-box">
      <input type="text" name="email" placeholder="Email" required>
    </div>
    <div class="input-box">
      <input type="password" name="password" placeholder="password" required>
    </div>
    <div class="input-box">
      <input type="password"  name="confirm" placeholder=" confirm password" required>
    </div>
    <button type="submit" name="save"class="btn">create account</button>
    <div class="register-link">
      <p>Already have an account? <a href="formm.php">Login</a></p>
      </div>
  </form>
</div>
</body>
</html>