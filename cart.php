<?php 
include('partials-front/menu.php'); 
if(!isset($_SESSION)) session_start();

// Remove item from cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header('location:'.SITEURL.'cart.php');
    exit;
}
?>

<section class="food-search">
  <div class="container" style="max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    
    <h2 class="text-center">🛒 Your Shopping Cart</h2>
    <br>

    <?php if(empty($_SESSION['cart'])): ?>
        <p class="text-center">Your cart is empty. <a href="<?php echo SITEURL; ?>">Go back to menu</a>.</p>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="tbl-full" style="margin: 0 auto; text-align:center; width: 100%; border-collapse: collapse;">
              <tr style="background:#f4f4f4;">
                <th>S.N.</th>
                <th>Food</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Action</th>
              </tr>
              <?php 
                $sn = 1; 
                $grand_total = 0;
                foreach($_SESSION['cart'] as $id => $item):
                  $line_total = $item['price'] * $item['quantity'];
                  $grand_total += $line_total;
              ?>
              <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo htmlspecialchars($item['title']); ?></td>
                <td>¢<?php echo $item['price']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>¢<?php echo $line_total; ?></td>
                <td><a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-danger">Remove</a></td>
              </tr>
              <?php endforeach; ?>
              <tr style="font-weight:bold;">
                <td colspan="4" align="right">Grand Total</td>
                <td colspan="2">¢<?php echo $grand_total; ?></td>
              </tr>
            </table>
        </div>

        <br>
        <div style="text-align:center;">
            <form action="order.php" method="POST">
                <input type="hidden" name="fromCart" value="1">
                <input type="submit" class="btn btn-primary" value="Order Now">
            </form>
        </div>
    <?php endif; ?>
  </div>
</section>

<?php include('partials-front/footer.php'); ?>