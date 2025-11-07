<?php  
// Exchange rate define karein  
$exchange_rate = 1; // Example exchange rate: 1 USD = 75 INR  

@include 'config.php';

// --- Update quantity ---
if (isset($_POST['update_update_btn'])) {
    $update_value = $_POST['update_quantity'];
    $update_id = $_POST['update_quantity_id'];
    $update_quantity_query = mysqli_query($conn, "UPDATE cart SET quantity = '$update_value' WHERE id = '$update_id'");
    if ($update_quantity_query) {
        header('location:cart.php');
    };
};

// --- Remove single item ---
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = '$remove_id'");
    header('location:cart.php');
};

// --- Delete all items ---
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM cart");
    header('location:cart.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

:root{
  --blue:#2980b9;
  --red:tomato;
  --orange:orange;
  --black:#333;
  --white:#fff;
  --bg-color:#eee;
  --dark-bg:rgba(0,0,0,.7);
  --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
  --border:.1rem solid #999;
}

*{
  font-family: 'Poppins', sans-serif;
  margin:0; padding:0;
  box-sizing: border-box;
  outline: none; border:none;
  text-decoration: none;
  text-transform: capitalize;
}

html{
  font-size: 62.5%;
  overflow-x: hidden;
}

.container{
  max-width: 1200px;
  margin:0 auto;
}

section{
  padding:2rem;
}

.heading{
  text-align: center;
  font-size: 3.5rem;
  text-transform: uppercase;
  color:var(--black);
  margin-bottom: 2rem;
}

.btn, .option-btn, .delete-btn{
  display: block;
  width: 100%;
  text-align: center;
  background-color: var(--blue);
  color:var(--white);
  font-size: 1.7rem;
  padding:1.2rem 3rem;
  border-radius: .5rem;
  cursor: pointer;
  margin-top: 1rem;
}

.btn:hover, .option-btn:hover, .delete-btn:hover{
  background-color: var(--black);
}

.option-btn{ background-color: var(--orange); }
.delete-btn{ margin-top: 0; background-color: var(--red); }

.shopping-cart table{
  text-align: center;
  width: 100%;
}

.shopping-cart table thead th{
  padding:1.5rem;
  font-size: 2rem;
  color:var(--white);
  background-color: var(--black);
}

.shopping-cart table tr td{
  border-bottom: var(--border);
  padding:1.5rem;
  font-size: 2rem;
  color:var(--black);
}

.shopping-cart table input[type="number"]{
  border: var(--border);
  padding:1rem 2rem;
  font-size: 2rem;
  color:var(--black);
  width: 10rem;
}

.shopping-cart table input[type="submit"]{
  padding:.5rem 1.5rem;
  cursor: pointer;
  font-size: 2rem;
  background-color: var(--orange);
  color:var(--white);
}

.shopping-cart table input[type="submit"]:hover{
  background-color: var(--black);
}

.table-bottom{
  background-color: var(--bg-color);
}

.checkout-btn{
  text-align: center;
  margin-top: 1rem;
}

.checkout-btn a{
  display: inline-block;
  width: auto;
}

.checkout-btn a.disabled{
  pointer-events: none;
  opacity: .5;
  user-select: none;
  background-color: var(--red);
}
</style>
</head>

<body>

<div class="container">
  <section class="shopping-cart">
    <h1 class="heading">shopping cart</h1>

    <table>
      <thead>
        <th>image</th>
        <th>name</th>
        <th>price</th>
        <th>quantity</th>
        <th>total price</th>
        <th>action</th>
      </thead>

      <tbody>
        <?php
        $select_cart = mysqli_query($conn, "SELECT * FROM cart");
        $grand_total = 0;

        if (mysqli_num_rows($select_cart) > 0) {
          while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
        ?>
            <tr>
              <td>
                <img src="image/<?php echo $fetch_cart['image']; ?>" height="100" alt="">
              </td>

              <td><?php echo $fetch_cart['name']; ?></td>

              <td>$<?php echo number_format($fetch_cart['price']); ?>/-</td>

              <td>
                <form action="" method="post">
                  <input type="hidden" name="update_quantity_id" value="<?php echo $fetch_cart['id']; ?>">
                  <input type="number" name="update_quantity" min="1" value="<?php echo $fetch_cart['quantity']; ?>">
                  <input type="submit" value="update" name="update_update_btn">
                </form>
              </td>

              <td>
                Rs.<?php 
                $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
                echo number_format($sub_total * $exchange_rate); 
                ?>/-
              </td>

              <td>
                <a href="cart.php?remove=<?php echo $fetch_cart['id']; ?>" 
                   onclick="return confirm('remove item from cart?')" 
                   class="delete-btn">
                   <i class="fas fa-trash"></i> remove
                </a>
              </td>
            </tr>
        <?php
            $grand_total += $sub_total;
          };
        };
        ?>

        <tr class="table-bottom">
          <td>
            <a href="product.php" class="option-btn" style="margin-top: 0;">continue shopping</a>
          </td>

          <td colspan="3">grand total</td>

          <td>
            Rs.<?php echo number_format($grand_total * $exchange_rate); ?>/-
          </td>

          <td>
            <a href="cart.php?delete_all" 
               onclick="return confirm('are you sure you want to delete all?');" 
               class="delete-btn">
               <i class="fas fa-trash"></i> delete all
            </a>
          </td>
        </tr>
      </tbody>
    </table>

    <div class="checkout-btn">
      <a href="checkout.php?total=<?php echo $grand_total * $exchange_rate; ?>&products=<?php echo urlencode(serialize($fetch_cart)); ?>" 
         class="btn <?= ($grand_total > 1) ? '' : 'disabled'; ?>">
         proceed to checkout
      </a>
    </div>
  </section>
</div>

<!-- custom js -->
<script>
let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

menu.onclick = () =>{
  menu.classList.toggle('fa-times');
  navbar.classList.toggle('active');
};

window.onscroll = () =>{
  menu.classList.remove('fa-times');
  navbar.classList.remove('active');
};

document.querySelector('#close-edit').onclick = () =>{
  document.querySelector('.edit-form-container').style.display = 'none';
  window.location.href = 'admin.php';
};
</script>

</body>
</html>
