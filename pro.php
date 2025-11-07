<?php
session_start();
@include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>
        /* header section start  */
body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    header {
      background-color: #333;
      color: #fff;
      padding: 5px;
      text-align: center;
    }

    nav {
      display: flex;
      justify-content: space-around;
      background-color: #555;
      padding: 15px;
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
        cursor: pointer;
        background-color: #333;
        color: #fff;
    }
    .cart-btn{
        background-color: #777;
        padding:10px 20px;
        border: none;
        border-radius: 5px; 
        color: #fff;
        transition: background-color 0.3s;

    }
    .cart-btn:hover{
        cursor: pointer;
        background-color: #333;
        color: #fff;
    }

    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }
    }
    /* header section end  */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #dee8e5 ;
            
        }


        .container {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 20px auto;
        }

        .product-list {
            flex: 1;
            display: flex;
            flex-wrap: wrap;
        }

        .product-item {
            width: 200px;
            background-color: #fff;
            margin: 10px;
            padding: 10px;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
            box-shadow: 8px 8px 8px rgb(78, 81, 78); 

        }

        .product-image {
            max-width: 100%;
            height: auto;
            size: 300px;
        }
        .add-to-cart-btn{
            background-color: #5d5b5b;
        padding:10px 20px;
        border: none;
        border-radius: 5px; 
        color: #fff;
        transition: background-color 0.3s;
        }
        .add-to-cart-btn:hover{
            cursor: pointer;
        background-color: #333;
        color: #fff;
        }

        .cart-sidebar {
            display: none;
            width: 300px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .cart-items {
            list-style: none;
            padding: 0;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .quantity {
            display: flex;
            align-items: center;
        }

        .quantity button {
            cursor: pointer;
            background-color: #dd0a0a;
            color: #fff;
            border: none;
            padding: 5px 10px;
            margin: 0 5px;
        }

        .remove-btn {
            background-color: #000000;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .close-btn {
            background-color: #e74c3c;
            color: #fff;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-top: 10px;
            text-align: center;
            width:100%;
            padding: 10px;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
        }
        .close-btn:hover{
            background-color: #765956;
            color: #fff;
        }


        .checkout-btn, .buy-now-btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
        }


        .buy-now-btn {
            background-color: #363736;
            color: #fff;
        }
        .buy-now-btn:hover{
            background-color: #707470;
            color: #000000;
        }

        /* .cart-btn {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-right: 10px;
        } */
    </style>
</head>
<body>
<!-- Header section start  -->
<header>
    <h1>Tools 'n' Timber</h1>
  </header>
  <nav>
    <a href="furniture.php">Home</a>
    <a href="aboutus.html">About</a>
    <a href="product.html">Products</a>
    <a href="galary.html">Galary</a>
    <a href="contact.php">Contact</a>
    <a href="registration.php" class="user-icon">Login</i></a>
    <!-- <button class="cart-btn" onclick="toggleSidebar()">Cart</button> -->
    <?php
        // Check if the user is logged in
        if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
            echo '<button class="cart-btn" onclick="toggleSidebar()">Cart</button>';
        } else {
            echo "<script>alert('Please Login. Otherwise you can not add the product to cart')</script>";

        }
    ?>
  </nav>
  <!-- Header section end  -->


  <!-- product section start  -->
<div class="container">
    <div class="product-list">
        <div class="product-item">
            <img src="./image/i1.jpg" alt="Product 1" class="product-image">
            <h3>Cutrain-Rod</h3>
            <p>Rs. 500</p>
            <button class="add-to-cart-btn" onclick="addToCart('Cutrain-Rod', 500)">Add to Cart</button>
        </div>

        <div class="product-item">
            <img src="./image/i2.jpg" alt="Product 2" class="product-image">
            <h3>Table</h3>
            <p>Rs. 1000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Table', 1000)">Add to Cart</button>
        </div>

        <div class="product-item">
            <img src="./image/i3.jpg" alt="Product 2" class="product-image">
            <h3>Wardrobe</h3>
            <p>Rs. 10,000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Almirah', 10000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i4.jpg" alt="Product 2" class="product-image">
            <h3>Dressing-Table</h3>
            <p>Rs. 5000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Dressing-Table', 5000)">Add to Cart</button>
        </div>
    
        <div class="product-item">
            <img src="./image/i9.jpg" alt="Product 2" class="product-image">
            <h3>Chair</h3>
            <p>Rs. 3000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Chair', 3000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i10.jpg" alt="Product 2" class="product-image">
            <h3>Red-Chair</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Red-Chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i11.jpg" alt="Product 2" class="product-image">
            <h3>Steel-Curtain-Rod</h3>
            <p>Rs. 700</p>
            <button class="add-to-cart-btn" onclick="addToCart('Steel-Curtain-Rod', 700)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i12.jpg" alt="Product 2" class="product-image">
            <h3>Sofa</h3>
            <p>Rs. 8000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Sofa', 8000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h6.jpg" alt="Product 2" class="product-image">
            <h3>Red-Gaming-Chair</h3>
            <p>Rs. 5000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Red-Gaming-Chair', 5000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h7.jpg" alt="Product 2" class="product-image">
            <h3>blue-Gaming-Chair</h3>
            <p>Rs. 3000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Blue-Gaming-Chair', 3000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h8.jpg" alt="Product 2" class="product-image">
            <h3>Black-Wardrobe</h3>
            <p>Rs.9000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Wardrobe', 9000)">Add to Cart</button>
        </div>
        
        <div class="product-item">
            <img src="./image/h1.jpg" alt="Product 2" class="product-image">
            <h3>Black-Gaming-Chair</h3>
            <p>Rs. 3500</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Gaming-Chair', 3500)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h3.jpg" alt="Product 2" class="product-image">
            <h3>Coffee-Table</h3>
            <p>Rs. 8000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Coffee-Table', 8000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h2.jpg" alt="Product 2" class="product-image">
            <h3>Futons</h3>
            <p>Rs.7000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Futons', 7000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h9.jpg" alt="Product 2" class="product-image">
            <h3>study-Chair</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Study chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i10.jpg" alt="Product 2" class="product-image">
            <h3>Red-Chair</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Red-Chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h1.jpg" alt="Product 2" class="product-image">
            <h3>Black-Gaming-Chair</h3>
            <p>Rs. 3400</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Gaming-Chair', 3400)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/table2.jpg" alt="Product 2" class="product-image">
            <h3>Wooden-Table</h3>
            <p>Rs. 1000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Wooden-Table', 1000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/tand.jpg" alt="Product 2" class="product-image">
            <h3>Shoe-Stand</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Shoe-Stand', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/stool1.jpg" alt="Product 2" class="product-image">
            <h3>Stool</h3>
            <p>Rs. 1000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Stool', 1000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i2.jpg" alt="Product 2" class="product-image">
            <h3>Table</h3>
            <p>Rs. 1500</p>
            <button class="add-to-cart-btn" onclick="addToCart('Table', 1500)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i1.jpg" alt="Product 2" class="product-image">
            <h3>Curtain-pipe</h3>
            <p>Rs.500</p>
            <button class="add-to-cart-btn" onclick="addToCart('Curtain-pipe', 500)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i10.jpg" alt="Product 2" class="product-image">
            <h3>Red-Chair</h3>
            <p>Rs. 3000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Red-Chair', 3000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h9.jpg" alt="Product 2" class="product-image">
            <h3>Study-Chair</h3>
            <p>Rs.2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Study-Chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i11.jpg" alt="Product 2" class="product-image">
            <h3>Steel-Curtain-Rod</h3>
            <p>$700</p>
            <button class="add-to-cart-btn" onclick="addToCart('Steel-Curtain-Rod', 700)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h8.jpg" alt="Product 2" class="product-image">
            <h3>Black-Wardrobe</h3>
            <p>Rs.9000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Wardrobe', 9000)">Add to Cart</button>
        </div>
        
        <div class="product-item">
            <img src="./image/h1.jpg" alt="Product 2" class="product-image">
            <h3>Black-Gaming-Chair</h3>
            <p>Rs. 3500</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Gaming-Chair', 3500)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h3.jpg" alt="Product 2" class="product-image">
            <h3>Coffee-Table</h3>
            <p>Rs. 8000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Coffee-Table', 8000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h2.jpg" alt="Product 2" class="product-image">
            <h3>Futons</h3>
            <p>Rs.7000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Futons', 7000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h9.jpg" alt="Product 2" class="product-image">
            <h3>study-Chair</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Study chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i10.jpg" alt="Product 2" class="product-image">
            <h3>Red-Chair</h3>
            <p>Rs. 2000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Red-Chair', 2000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/h1.jpg" alt="Product 2" class="product-image">
            <h3>Black-Gaming-Chair</h3>
            <p>Rs. 3400</p>
            <button class="add-to-cart-btn" onclick="addToCart('Black-Gaming-Chair', 3400)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/table2.jpg" alt="Product 2" class="product-image">
            <h3>Wooden-Table</h3>
            <p>Rs. 1000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Wooden-Table', 1000)">Add to Cart</button>
        </div>
        <div class="product-item">
            <img src="./image/i2.jpg" alt="Product 2" class="product-image">
            <h3>Table</h3>
            <p>Rs. 1000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Table', 1000)">Add to Cart</button>
        </div>

        <div class="product-item">
            <img src="./image/i3.jpg" alt="Product 2" class="product-image">
            <h3>Wardrobe</h3>
            <p>Rs. 10,000</p>
            <button class="add-to-cart-btn" onclick="addToCart('Almirah', 10000)">Add to Cart</button>
        </div>
    </div>
<!-- product section end  -->

<!-- cart sidebar start  -->
    <div class="cart-sidebar" id="cartSidebar">
        <h2>Shopping Cart</h2>
        <ul class="cart-items" id="cartItems">
        </ul>
        <p>Total: Rs.<span id="totalAmount">0.00</span></p>
        <button class="close-btn" onclick="toggleSidebar()">Close</button>
        <button class="buy-now-btn" onclick="buyNow()">Buy Now</button>
    </div>
</div>

<!-- cart sidebar section end  -->

<script>
    let cartItems = [];
    function addToCart(productName, price) {
        const item = {
            productName: productName,
            price: price,
            quantity: 1
        };
        const existingItem = cartItems.find(i => i.productName === productName);
        if (existingItem) {
            existingItem.quantity++;
        } else {
            cartItems.push(item);
        }
        updateCart();
    }

    function updateCart() {
        const cartList = document.getElementById('cartItems');
        const totalAmountElement = document.getElementById('totalAmount');
        let totalAmount = 0;

        cartList.innerHTML = '';

        
        cartItems.forEach(item => {
            const listItem = document.createElement('li');
            listItem.className = 'cart-item';
            listItem.innerHTML = `
                <span>${item.productName}</span>
                <div class="quantity">
                    <button onclick="decreaseQuantity('${item.productName}')">-</button>
                    ${item.quantity}
                    <button onclick="increaseQuantity('${item.productName}')">+</button>
                </div>
                <span>Rs.${(item.price * item.quantity).toFixed(2)}</span>
                <button class="remove-btn" onclick="removeFromCart('${item.productName}')">Remove</button>
            `;
            cartList.appendChild(listItem);

            // Update total amount
            totalAmount += item.price * item.quantity;
        });

        // Update total amount in the sidebar
        totalAmountElement.textContent = totalAmount.toFixed(2);
    }

    function removeFromCart(productName) {
        cartItems = cartItems.filter(item => item.productName !== productName);
        updateCart();
    }

    function increaseQuantity(productName) {
        const item = cartItems.find(i => i.productName === productName);
        if (item) {
            item.quantity++;
            updateCart();
        }
    }

    function decreaseQuantity(productName) {
        const item = cartItems.find(i => i.productName === productName);
        if (item && item.quantity > 1) {
            item.quantity--;
            updateCart();
        }
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('cartSidebar');
        sidebar.style.display = (sidebar.style.display === 'none' || sidebar.style.display === '') ? 'block' : 'none';
    }


    function buyNow() {
        const productNames = cartItems.map(item => item.productName).join(', ');
        const totalAmount = document.getElementById('totalAmount').textContent;
        window.location.href = `payment.php?products=${productNames}&total=${totalAmount}`;
    }
    // Check if the user is logged in on page load
    document.addEventListener('DOMContentLoaded', function () {
        const cartButton = document.querySelector('.cart-btn');
        <?php
            // Check if the user is logged in
            if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
                echo 'cartButton.style.display = "none";';
            }
        ?>
    });

   
</script>

</body>
</html>
