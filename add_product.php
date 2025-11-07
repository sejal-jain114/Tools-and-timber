<?php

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


// Function to display products
function displayProducts($conn) {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Product List</h2>";
        echo "<table border='1'><tr><th>ID</th><th>Product Name</th><th>Price</th><th>Quantity</th><th>Actions</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["productName"]."</td><td>".$row["price"]."</td><td>".$row["quantity"]."</td><td><a href='?action=update&id=".$row["id"]."'>Update</a> | <a href='?action=delete&id=".$row["id"]."'>Delete</a></td></tr>";
        }
        echo "</table>";
    } else {
        echo "0 results";
    }
}

// Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addProduct'])) {
    $productName = $_POST["productName"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    $sql = "INSERT INTO products (productName, price, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $productName, $price, $quantity);

    if ($stmt->execute() === TRUE) {
        echo "<p>Product added successfully</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
}

// Update Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateProduct'])) {
    $id = $_POST["id"];
    $quantity = $_POST["quantity"];

    $sql = "UPDATE products SET quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $quantity, $id);

    if ($stmt->execute() === TRUE) {
        echo "<p>Product quantity updated successfully</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
}

// Delete Product
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute() === TRUE) {
        echo "<p>Product deleted successfully</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
</head>
<body>
    <h1>Admin Panel</h1>

    <!-- Add Product Form -->
    <h2>Add Product</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        Product Name: <input type="text" name="productName"><br>
        Price: <input type="text" name="price"><br>
        Quantity: <input type="text" name="quantity"><br>
        <input type="submit" name="addProduct" value="Add Product">
    </form>

    <!-- Update Product Form -->
    <h2>Update Product Quantity</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        Product ID: <input type="text" name="id"><br>
        New Quantity: <input type="text" name="quantity"><br>
        <input type="submit" name="updateProduct" value="Update Quantity">
    </form>

    <!-- Display Products -->
    <?php displayProducts($conn); ?>

</body>
</html>

<?php
$conn->close();
?>
