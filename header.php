<header class="header">

   <div class="flex">

      <a href="#" class="logo">Tool N Timber</a>

      <nav class="navbar">
         <a href="product.php">view products</a>
                  <a href="admin_dashboard.php">Back To Dashboard</a>

      </nav>

      <?php
      
      $select_rows = mysqli_query($conn, "SELECT * FROM `cart`") or die('query failed');
      $row_count = mysqli_num_rows($select_rows);

      ?>
      <div id="menu-btn" class="fas fa-bars"></div>

   </div>

</header>