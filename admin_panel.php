<?php
    session_start();
    // Check if the user is an admin, you may implement proper admin authentication logic here.
    // For simplicity, let's assume the user is always an admin for this example.
    $isAdmin = true;

    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "shopping_cart";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch all products from the database
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Welcome to Admin Panel</h2>
        <?php if ($isAdmin): ?>
            <!-- Form for adding new product -->
            <form action="add_product.php" method="post">
                <input type="text" name="product_name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Price" required>
                <button type="submit">Add Product</button>
            </form>
            <hr>
        <?php endif; ?>

        <!-- Display existing products -->
        <h3>Existing Products</h3>
        <ul>
            <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<li>{$row['product_name']} - {$row['price']}";
                        if ($isAdmin) {
                            echo " <a href='update_product.php?id={$row['id']}'>Edit</a> | ";
                            echo "<a href='delete_product.php?id={$row['id']}'>Delete</a>";
                        }
                        echo "</li>";
                    }
                } else {
                    echo "0 results";
                }
                $conn->close();
            ?>
        </ul>
    </div>
</body>
</html>
