
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "shopdatabase";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Thank you for contacting us!</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

    <title>Contact Form</title>
</head>
<style>
     /* header section start  */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    header {
      background-color: #333;
      color: #fff;
      padding: 2px;
      text-align: center;
    }

    nav {
      display: flex;
      justify-content: space-around;
      background-color: #555;
      padding: 10px;
    }

    nav a {
      text-decoration: none;
      color: #fff;
      padding: 8px 16px;
      border-radius: 4px;
      margin-right: 20px;
      transition: background-color 0.3s;
    }

    nav a:hover {
      background-color: #777;
    }

    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }
    }
    /* header section end  */
    
/* Contact Section Start */
.contact-form h1{
    text-align:center;
    font-size: 50px;
    font-weight: 600;
    color: rgb(0, 0, 0);
    padding-top: 2px;
}
.contact{
    padding: 100px  120px;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    align-items: center;
    padding-bottom: 20px;
    background-color: rgb(231, 236, 241);

}
.contact-img img{
    width: 600px;
    height:450px;
    border-radius:10px;
    padding-top: 20px;
}
.contact-form form{
    position: relative;
    text-align: center;
}
.contact-form form input,
form textarea{
    width: 100%;
    padding: 15px;
    background: rgb(162, 155, 155);
    color: rgb(13, 13, 13);
    font-size: 15px;
    border:none;
    border-radius: 5px;
    margin-bottom: 10px;
}
.contact-form textarea{
    resize: none;
    height: 160px;
    border:none;

}
button {
    padding: 10px 15px;
    border-radius: 4px;
    cursor: pointer;
    background: rgb(33, 35, 34);
    color: rgb(248, 245, 245);
    width: 160px; 
    text-align: center; 
}
button:hover {
    width: 175px;
}

@media (max-width:920px){
    .contact{
        grid-template-columns: 1fr;
    }
    .contact-img img{
        width: 100%;
        height: auto;
        max-width: 100%;
        position: static;    
    }
} 
/* Contact Section End */

    
</style>
<body>


   <!-- Header section start  -->
   <header>
    <h1>Tools 'n' Timber</h1>
  </header>

  <nav>
    <a href="furniture.php">Home</a>
    <a href="aboutus.html">About</a>
    <a href="product.php">Products</a>
    <a href="galary.html">Galary</a>
    <a href="contact.php">Contact</a>
    <a href="registration.php" class="user-icon">Login</i></a>

  </nav>
  <!-- Header section end  -->


<!-- Contact Section Start -->
<div class="contact" id="contact">
    <div class="contact-img">
        <img src="image/contact1.jpg" alt="">
        </div>
    <div class="contact-form">
        <h1>Contact</h1>
        <form method="post" action="">

        <!-- <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> -->
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" cols="35" rows="14" placeholder="Message" required></textarea>
        <button type="submit">Submit</button>
        </form>
        </div>
    </div>
</div>

<!-- Contact Section End -->

</body>
</html>
