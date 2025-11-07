<?php
session_start();

if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}


// logout
if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: furniture.php");
    exit();
}
?>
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
  <title>Tools 'n' Timber</title>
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
    }

    nav a:hover {
      background-color: #777;
    }
    .right span{
        color:white;
        font-size:17px;
        margin-top:4px;
    }

    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }
    }
    /* header section end  */


    /* Home Section Start */
.home{
    width: 100%;
    height: 670px;
    background-image: url(./image/bg1.jpg);
    background-repeat: no-repeat;
    background-size: cover;
}
.home .main-text{
    text-align: center;
    padding: 150px 15% 10px;
}
.main-text h1{
    font-size: 40px;
    color:rgb(35, 31, 31);
    margin-bottom: 10px;
}
.center h3{
    font-size:60px;
    text-align:center;
    color:black;
    font-weight:bold;
}
.home .main-text p{
    color: rgb(35, 31, 31);
    font-weight:600;
    margin-top: 2px;
    font-size: 20px;
}
#btn{
    width: 200px;
    height: 36px;
    font-weight: bold;
    background: white;
    color: #000000;
    border: 2px solid #000000;
    border-radius: 5px;
    transition: 0.5s;
    cursor: pointer;
}
#btn:hover{
    background-color: #474948;
    color: white;
}
/* Home Section End */


/* Top Section Card Start */
.offers{
    padding: 10px 8% 20px;
    background: #e0dcdc;
}
.offer-content{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,auto));
    align-items: center;
    gap: 40px;
    margin-top: 30px;
}
.offer-content .row{
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    cursor: pointer;
}

.offer-content .row i{
    font-size: 50px;
    color: #000000;
}
.offer-content .row h3{
    margin-left: 5px;
}
.offer-content .row p{
    margin-left: 5px;
}
@media (max-width:920px){
    .offer-content{
        grid-template-columns: 1fr;
    }
}
/* Top Section Card End */

/* image section start  */
.container{
    margin: 0;
    padding-top: 100px;
    padding-bottom: 10px;
    width: 100%; 
    align-items: center;
    box-sizing: border-box;
    padding-left: 60px;
    padding-right: 60px; 
    background-color: rgb(231, 236, 241);

}

 .slider-wrapper {
  position: relative;
}
  
.slider-wrapper .image-list {
  display: grid;
  grid-template-columns: repeat(20, 1fr);
  gap: 18px;
  font-size: 0;
  list-style: none;
  margin-bottom: 30px;
  overflow-x: auto;
  scrollbar-width: none;
}

.slider-wrapper .image-list .image-item {
  width: 325px;
  height: 400px;
  object-fit: cover;
}

/* Styles for mobile and tablets */
@media only screen and (max-width: 1023px) {
  .slider-wrapper .image-list {
    gap: 10px;
    margin-bottom: 15px;
    scroll-snap-type: x mandatory;
  }

  .slider-wrapper .image-list .image-item {
    width: 280px;
    height: 380px;
  }
}
/* image section end  */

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



/* Footer start  */
footer {
    position: fixed;
}
@media (max-height:800px) {
    footer {
        position:static;
    }
}
.footer-distributed {
    background-color:rgb(56, 53, 53);
    box-sizing: border-box;
    width: 100%;
    text-align: left;
    padding: 50px 50px 60px 50px;
    margin-top: 0;
}

.footer-distributed .footer-left, .footer-distributed .footer-center, .footer-distributed .footer-right {
    display: inline-block;
    vertical-align: top;
} 

/* Footer left */

.footer-distributed .footer-left {
    width: 30%;
}
.footer-distributed h3 {
    color: #ffffff;
    font-size: 40px;
    font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    margin: 0;
} 
/* Footer links */
.footer-distributed .footer-links {
    color: #ffffff;
    margin-top: 20px;
}
.footer-distributed .footer-links a {
    display: inline-block;
    text-decoration: none;
    color:#ffffff;
}
.footer-distributed .footer-company-name {
    color: #8f9296;
    font-size: 14px;
    margin-top: 10px;
}

/* Footer Center */
.footer-distributed .footer-center {
    width: 35%;
}
.footer-distributed .footer-center i {
    color: #ffffff;
    font-size: 25px;
    border-radius: 50%;
    text-align: center;
    line-height: 25px;
    margin: 10px 15px;
    vertical-align: middle;
}
.footer-distributed .footer-center p {
    display: inline-block;
    color: white;
    vertical-align: middle;
    font-size: 20px;
}
.footer-distributed .footer-center p a {
    color: #dbb82c;
    text-decoration: none;
}  
/* Footer Right */
.footer-distributed .footer-right {
    width: 30%;
}
.footer-distributed .footer-company-about {
    line-height: 20px;
    color: #92999f;
    font-size: 16px;
}

.footer-distributed .footer-company-about span {
    display: block;
    color: #ffffff;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}

.footer-distributed .footer-icons {
    margin-top: 25px;
}

.footer-distributed .footer-icons a {
    display: inline-block;
    width: 35px;
    height: 35px;
    cursor: pointer;
    background-color: #33383b;
    border-radius: 2px;
    font-size: 20px;
    color: #ffffff;
    text-align: center;
    line-height: 35px;
    margin-right: 3px;
    margin-bottom: 5px;
}

.footer-distributed .footer-icons a:hover {
    background-color: rgb(134, 134, 184);
}

.footer-links a:hover {
    color:rgb(134, 134, 184);
}

@media (max-width: 880px) {
    .footer-distributed .footer-left, .footer-distributed .footer-center, .footer-distributed .footer-right {
        display: block;
        width: 100%;
        margin-bottom: 40px;
        text-align: center;
    }
    .footer-distributed .footer-center i {
        margin-left: 0;
    }
} 
/* Footer end  */


/* sidebar section start  */
.sidenav {
    height: 100%;
    width: 0;
    position: fixed;
    z-index: 1;
    top: 0;
    right: 0;
    background-color: #555;
    overflow-x: hidden;
    transition: 0.5s;
    padding-top: 60px;
    color: white;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

.sidenav .row {
    padding: 20px;
    font-size: 18px;
    cursor: pointer;
    width: 100%;
    color: white;
    box-sizing: border-box;
}
.sidenav a{
    color: white;
}
.sidenav .row:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

.sidenav.active {
    width: 250px;
}

.sidenav-overlay {
    height: 100%;
    width: 100%;
    position: fixed;
    top: 0;
    left: 0;
    background-color: transparent;
    z-index: 0;
}

.sidenav-overlay.active {
    background-color: rgba(0, 0, 0, 0.5);
}
/* sidebar section end  */
</style>
<body>
     <!-- Header section start  -->
  <header>
    <h1>Tools 'n' Timber</h1>
  </header>
  <nav>
    <a href="furniture.html">Home</a>
    <a href="aboutus.html">About</a>
    <a href="product.php">Products</a>
    <a href="galary.html">Galary</a>
    <a href="contact.php">Contact</a>
    <div class="right ">
            <?php if ($isLoggedIn): ?>
            <span class="fa-solid fa-gear" id="gear "onclick="toggleSettings()"></span>
            <?php else: ?>
                <a href="registration.php" class="fa-solid fa-user"></a>
            <?php endif; ?>
        </div>

        <!-- Side Navbar for Settings -->
      <div class="sidenav" id="settingsNav">
    <a href="javascript:void(0)" class="closebtn" onclick="toggleSettings()">&times;</a>
    
    <div class="row"><a href="profile.php">Profile</a></div>

    <?php 
    // 🧠 Agar admin login hua hai to 3rd option dikhao
    if (isset($_SESSION['username']) && isset($_SESSION['password']) && 
        $_SESSION['username'] === 'admin@gmail.com' && $_SESSION['password'] === '1233') {
        echo '<div class="row"><a href="admin_dashboard.php">Admin Panel</a></div>';
    }
    ?>

    <div class="row"><a href="logout.php">Logout</a></div>
</div>



</header>
</section>
  </nav>

  <!-- Header section end  -->

   <!-- Home Section Start -->
 <div class="home">
    <div class="main-text">
    <div class="home-btn">
        <div style="text-align: left; margin-top: 0px; font-size: smaller; padding: top 0px; ">
        <?php if ($isLoggedIn): ?>
        <div class="center">
            <h3>Welcome, <?php echo $username; ?>!</h3>
        </div>
    <?php endif; ?>
        </div>
    </div>
        <h1>Tools 'n' Timber</h1>
        <p> "Transform your living spaces with timeless elegance. Our furniture shop curates a unique blend of modern design and classic craftsmanship, offering pieces that inspire and elevate your home. Discover the artistry in every detail, as we redefine comfort and style. Experience the essence of sophistication at our furniture emporium."</p>
        <a href="product.php"><button id="btn">Order Now</button></a>
    </div>
  </div>
  <!-- Home Section End -->
    

  <!-- Top Section Card Start -->
 <section class="offers">
    <div class="offer-content">
        <div class="row">
            <i class="fa-solid fa-truck-fast"></i>
            <h3>Free Delivery</h3>
            <p>Enjoy free delivery on all orders!</p>
        </div>
        <div class="row">
            <i class="fa-solid fa-headset"></i>
            <h3>Support 24/7</h3>
            <p>Reliable 24/7 support at your service.</p>
        </div>
        <div class="row">
            <i class="fa-solid fa-cart-shopping"></i>
            <h3>Secure Shopping</h3>
            <p>Shop confidently with our secure platform.</p>
        </div>
    </div>
</section>
<!-- Top Section Card End -->


<!-- image section start  -->

<div class="container">
    <div class="slider-wrapper">
      <ul class="image-list">
        <img class="image-item" src="./image/image1.jpg" alt="img-1" />
        <img class="image-item" src="./image/image2.jpg" alt="img-2" />
        <img class="image-item" src="./image/image3.jpg" alt="img-3" />
        <img class="image-item" src="./image/image4.jpg" alt="img-4" />
        <img class="image-item" src="./image/image5.jpg" alt="img-5" />
        <img class="image-item" src="./image/image6.jpg" alt="img-6" />
        <img class="image-item" src="./image/image7.jpg" alt="img-7" />
        <img class="image-item" src="./image/image8.jpg" alt="img-8" />
        <img class="image-item" src="./image/image9.jpg" alt="img-9" />
        <img class="image-item" src="./image/image4.jpg" alt="img-10" />
        <img class="image-item" src="./image/image3.jpg" alt="img-4" />
        <img class="image-item" src="./image/image5.jpg" alt="img-5" />
        <img class="image-item" src="./image/image6.jpg" alt="img-6" />
        <img class="image-item" src="./image/image7.jpg" alt="img-7" />
        <img class="image-item" src="./image/image1.jpg" alt="img-1" />
        <img class="image-item" src="./image/image2.jpg" alt="img-2" />
        <img class="image-item" src="./image/image3.jpg" alt="img-3" />
        <img class="image-item" src="./image/image4.jpg" alt="img-4" />
        <img class="image-item" src="./image/image5.jpg" alt="img-5" />
        <img class="image-item" src="./image/image6.jpg" alt="img-5" />        
      </ul>
    </div>
  </div>
  <!-- image section end  -->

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

    
    <!-- footer start -->
    <footer class="footer-distributed">
        <div class="footer-left">
            <h3>Tools 'n' Timber</h3>
            <p class="footer-links">
                <a href="furniture.php">Home</a>
                |
                <a href="aboutus.html">About</a>
                |
                <a href="product.php">Products</a>
                |
                <a href="galary.html">Galary</a>
                |
                <a href="contact.php">Contact</a>
            </p>
            <p class="footer-company-name">Created By Ms Sejal Jain & Bhavyata Dhakariya</p>
        </div>
        <div class="footer-center">
            <div>
                <i class="fa fa-map-marker"></i>
                <p>Station Road,Gole Bazar Katni Mp 483501</p>
            </div>
            <div>
                <i class="fa fa-phone"></i>
                <p>+91 7271349988</p>
            </div>
            <div>
                <i class="fa fa-envelope"></i>
                <p><a href="mailto:jainsejal499@gmail.com?subject=Hello&body=Hi%20there!">jainsejal499@gmail.com</a></p>
            </div>
        </div>
        <div class="footer-right">
            <p class="footer-company-about">
                <span>About the shop</span>
                Experience personalized service as our knowledgable staff guide you through our diverse selection, Helping you find the perfect furniture to enhance every room in your home.
            </p>
            <div class="footer-icons">
                <a href="https://www.facebook.com"> <i class="fa-brands fa-facebook"></i></a>
                <a href="https://www.youtube.com"> <i class="fa-brands fa-youtube"></i> </a>
                <a href="https://www.twitter.com"> <i class="fa-brands fa-twitter"></i> </a>
                <a href="https://www.instagram.com"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </footer>
<script>
    function toggleSettings() {
    const settingsNav = document.getElementById("settingsNav");
    const overlay = document.createElement("div");
    overlay.className = "sidenav-overlay";
    overlay.onclick = function () {
        toggleSettings();
        this.remove();
    };

    if (settingsNav.classList.contains("active")) {
        settingsNav.classList.remove("active");
    } else {
        settingsNav.classList.add("active");
        document.body.appendChild(overlay);
    }
}
</script> 
</body>
</html>