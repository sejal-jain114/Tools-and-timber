<?php
session_start();
include 'config.php'; // Include your database connection file

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if product already exists in cart, update quantity if so
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Remove product from cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
}

// Retrieve existing products from the database
$select = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles */
    </style>
</head>

<body>
    <!-- Header Section -->
    <header>
        <!-- Your header content -->
    </header>

    <?php
    if (isset($message)) {
        foreach ($message as $message) {
            echo '<span class="message">' . $message . '</span>';
        }
    }
    ?>

    <div class="container">
        <div class="product-display">
            <table class="product-display-table">
                <thead>
                    <tr>
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <?php while ($row = mysqli_fetch_assoc($select)) { ?>
                    <tr>
                        <td><img src="image/<?php echo $row['image']; ?>" height="100" alt=""></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>Rs.<?php echo $row['price']; ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="number" name="quantity" value="1" min="1">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="submit" name="add_to_cart" value="Add to Cart">
                            </form>
                        </td>
                        <td>
                            <a href="product_page.php?remove=<?php echo $row['id']; ?>" class="btn">Remove</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <!-- Display items in the cart -->
        <div class="cart-display">
            <h2>Cart Items</h2>
            <ul>
                <?php foreach ($_SESSION['cart'] as $product_id => $quantity) {
                    // Retrieve product details from database
                    $product_query = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
                    $product = mysqli_fetch_assoc($product_query);
                ?>
                    <li>
                        <?php echo $product['name']; ?> -
                        Quantity: <?php echo $quantity; ?>
                        <a href="product_page.php?remove=<?php echo $product_id; ?>">Remove</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <!-- JavaScript Section -->
    <script>
        // Your JavaScript code
    </script>
</body>

</html>
