<?php
include('config/constants.php');
session_start();

if(!isset($_SESSION['user_id'])){
    header("location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];

// Get all items from cart
$sql = "SELECT * FROM tbl_cart WHERE customer_id='$customer_id'";
$res = mysqli_query($conn, $sql);

while($row=mysqli_fetch_assoc($res)){
    $food_id = $row['food_id'];
    $qty = $row['quantity'];

    // Insert into orders
    mysqli_query($conn, "INSERT INTO tbl_order SET 
        food_id='$food_id',
        qty='$qty',
        status='Ordered',
        customer_id='$customer_id',
        order_date=NOW()
    ");
}

// Clear cart
mysqli_query($conn, "DELETE FROM tbl_cart WHERE customer_id='$customer_id'");

echo "<h2 style='text-align:center;'>🎉 Your order has been placed successfully!</h2>";
echo "<p style='text-align:center;'><a href='index.php'>Go back to Home</a></p>";
?>