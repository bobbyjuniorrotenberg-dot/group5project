<?php
include('config/constants.php');

if(isset($_POST['order_id'], $_POST['rating'], $_POST['review_text'])){
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    // Get customer contact from order
    $sql = "SELECT customer_contact FROM tbl_order WHERE id=$order_id";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    $customer_contact = $row['customer_contact'];

    // Insert review
    $sqlInsert = "INSERT INTO tbl_review (order_id, customer_contact, rating, review_text) 
                  VALUES ($order_id, '$customer_contact', $rating, '$review_text')";
    if(mysqli_query($conn, $sqlInsert)){
        $stars = str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
        echo "<p style='color:green;'><strong>Rating:</strong> $stars<br><strong>Comment:</strong> ".htmlspecialchars($review_text)."</p>";
    } else {
        echo "<p style='color:red;'>Failed to submit review. Try again.</p>";
    }
}
?>