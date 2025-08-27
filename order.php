<?php 
include('partials-front/menu.php'); 
if(!isset($_SESSION)) session_start();
?>

<?php 
// --- Detect Request Source ---
if (isset($_GET['food_id'])) {
    // Single food order
    $food_id = (int)$_GET['food_id'];
    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        $title = $row['title'];
        $price = $row['price'];
        $image_name = $row['image_name'];
    } else {
        header('location:'.SITEURL); exit;
    }
} elseif (isset($_POST['fromCart'])) {
    // Coming from cart
    if (empty($_SESSION['cart'])) { header('location:'.SITEURL.'cart.php'); exit; }
} else {
    header('location:'.SITEURL); exit;
}
?>

<section class="food-search">
  <div class="container">
    <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

    <form action="" method="POST" class="order">
      <?php if(isset($_GET['food_id'])): ?>
        <!-- Single Food UI -->
        <fieldset>
          <legend>Selected Food</legend>
          <div class="food-menu-img">
            <?php if($image_name==""): ?>
              <div class='error'>Image not Available.</div>
            <?php else: ?>
              <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" 
                   alt="<?php echo htmlspecialchars($title); ?>" 
                   class="img-responsive img-curve">
            <?php endif; ?>
          </div>

          <div class="food-menu-desc">
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <input type="hidden" name="food" value="<?php echo htmlspecialchars($title); ?>">

            <p class="food-price">¢<?php echo $price; ?></p>
            <input type="hidden" name="price" value="<?php echo $price; ?>">

            <div class="order-label">Quantity <span style="color:red">*</span></div>
            <input type="number" name="qty" class="input-responsive" value="1" min="1" required>
          </div>
        </fieldset>
      <?php else: ?>
        <!-- Cart Order UI -->
        <fieldset>
          <legend>Your Cart Items</legend>
          <table class="tbl-full">
            <tr>
              <th>Food</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
            </tr>
            <?php 
              $grand_total = 0;
              foreach($_SESSION['cart'] as $it){
                $line_total = $it['price'] * $it['quantity'];
                $grand_total += $line_total;
                echo "<tr>
                        <td>".htmlspecialchars($it['title'])."</td>
                        <td>¢{$it['price']}</td>
                        <td>{$it['quantity']}</td>
                        <td>¢{$line_total}</td>
                      </tr>";
              }
              echo "<tr>
                      <td colspan='3' align='right'><strong>Grand Total</strong></td>
                      <td><strong>¢{$grand_total}</strong></td>
                    </tr>";
            ?>
          </table>
          <input type="hidden" name="fromCart" value="1">
        </fieldset>
      <?php endif; ?>

      <!-- Delivery Details -->
      <fieldset>
        <legend>Delivery Details</legend>

        <div class="order-label">Full Name <span style="color:red">*</span></div>
        <input type="text" name="full-name" placeholder="E.g. Osei Bobie" class="input-responsive" required>

        <div class="order-label">Phone Number <span style="color:red">*</span></div>
        <input type="tel" name="contact" placeholder="E.g. 0543000000" 
               class="input-responsive" required pattern="[0-9]{10}" 
               title="Please enter exactly 10 digits (numbers only)">

        <div class="order-label">Email (Optional)</div>
        <input type="email" name="email" placeholder="E.g. name@example.com" class="input-responsive">

        <div class="order-label">Address <span style="color:red">*</span></div>
        <textarea name="address" rows="6" placeholder="E.g. Street, town, city" class="input-responsive" required></textarea>

        <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
      </fieldset>
    </form>

    <?php 
    // ------------------ HANDLE SUBMIT ------------------
    if (isset($_POST['submit'])) {
        $order_date = date("Y-m-d H:i:s");
        $status = "Ordered";

        $customer_name    = mysqli_real_escape_string($conn, $_POST['full-name']);
        $customer_contact = mysqli_real_escape_string($conn, $_POST['contact']);
        $customer_email   = trim($_POST['email']) !== '' ? mysqli_real_escape_string($conn, $_POST['email']) : NULL;
        $customer_address = mysqli_real_escape_string($conn, $_POST['address']);

        // CART ORDER (grouped)
        if (isset($_POST['fromCart']) && !empty($_SESSION['cart'])) {
            $order_group = 'ORD'.date('ymdHis').rand(10,99);

            $grand_total = 0;
            foreach($_SESSION['cart'] as $it){ $grand_total += ($it['price'] * $it['quantity']); }

            $all_ok = true;
            foreach($_SESSION['cart'] as $it){
                $food  = mysqli_real_escape_string($conn, $it['title']);
                $price = (float)$it['price'];
                $qty   = (int)$it['quantity'];
                $total = $price * $qty;

                $sql2 = "INSERT INTO tbl_order SET 
                    order_group = '$order_group',
                    food = '$food',
                    price = $price,
                    qty = $qty,
                    total = $total,
                    group_total = $grand_total,
                    order_date = '$order_date',
                    status = '$status',
                    customer_name = '$customer_name',
                    customer_contact = '$customer_contact',
                    customer_email = ".($customer_email ? "'$customer_email'" : "NULL").",
                    customer_address = '$customer_address'
                ";
                $res2 = mysqli_query($conn, $sql2);
                if(!$res2) $all_ok = false;
            }

            if ($all_ok) {
                unset($_SESSION['cart']); // clear cart
                echo "<div class='success text-center'>Order <strong>#{$order_group}</strong> placed successfully! We’ll contact you soon.</div>";
            } else {
                echo "<div class='error text-center'>Failed to place your cart order. Please try again.</div>";
            }
        }
        // SINGLE ITEM ORDER
        else if (isset($_POST['food'], $_POST['price'], $_POST['qty'])) {
            $food  = mysqli_real_escape_string($conn, $_POST['food']);
            $price = (float)$_POST['price'];
            $qty   = (int)$_POST['qty'];
            $total = $price * $qty;

            $sql2 = "INSERT INTO tbl_order SET 
                food = '$food',
                price = $price,
                qty = $qty,
                total = $total,
                order_date = '$order_date',
                status = '$status',
                customer_name = '$customer_name',
                customer_contact = '$customer_contact',
                customer_email = ".($customer_email ? "'$customer_email'" : "NULL").",
                customer_address = '$customer_address'
            ";
            $res2 = mysqli_query($conn, $sql2);

            if($res2){
                $row_id = mysqli_insert_id($conn);
                echo "<div class='success text-center'>Food Ordered Successfully.</div>";
                echo "<p class='text-center'>Your order reference is <strong>#{$row_id}</strong>.</p>";
            } else {
                echo "<div class='error text-center'>Failed to Order Food.</div>";
            }
        } else {
            echo "<div class='error text-center'>Nothing to order.</div>";
        }
    }
    ?>
  </div>
</section>

<?php include('partials-front/footer.php'); ?>