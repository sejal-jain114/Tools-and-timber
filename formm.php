<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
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
        $email = $_POST["email"];
        $password = $_POST["password"];

        $checkUserQuery = "SELECT * FROM customer WHERE email = '$email'";
        $result = $conn->query($checkUserQuery);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

    

 // 🔐 Admin login check
if ($email === 'admin@gmail.com' && $password === '1233') {
    session_start();
    $_SESSION["username"] = 'admin@gmail.com';
    $_SESSION["password"] = '1233';
    header("Location: furniture.php");
    exit();

} elseif (password_verify($password, $user["password"])) {
    // ✅ Normal user login
    session_start();
    $_SESSION["username"] = $user["username"];
    $_SESSION["password"] = $password; // store for later checks
    
    header("Location: furniture.php");
    exit();

} else {
    echo "<script>alert('Incorrect password. Please try again.')</script>";
}

        }
    }
    
    $conn->close();
    ?>
  
<div class="wrapper">
  
<form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
           <h1>USER LOGIN</h1>
             <div class="input-box">
             <input type="text" name="email" placeholder="email" required>
             </div>
             <div class="input-box">
             <input type="password" name="password" placeholder="password" required>
             </div>
             <button type="submit" name="submit" class="btn">login</button>
             <div class="register-link">
             <p> Create new account<a href="registration.php">Register</a></p>
             </div>
           
            </form>
</div>
</body>
</html>