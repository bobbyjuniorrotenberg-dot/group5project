<?php
include('config/constants.php');

if (isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);

    // Update order status to Delivered
    $sql = "UPDATE tbl_order SET status='Delivered' WHERE id=$order_id";
    $res = mysqli_query($conn, $sql);

    if ($res) {
        // Fetch updated order details
        $sql2 = "SELECT * FROM tbl_order WHERE id=$order_id";
        $res2 = mysqli_query($conn, $sql2);

        if ($res2 && mysqli_num_rows($res2) > 0) {
            $row = mysqli_fetch_assoc($res2);

            $food = $row['food'];
            $price = $row['price'];
            $qty = $row['qty'];
            $total = $row['total'];
            $status = $row['status'];

            echo "<p><strong>Food:</strong> $food</p>";
            echo "<p><strong>Price:</strong> GH₵ $price</p>";
            echo "<p><strong>Quantity:</strong> $qty</p>";
            echo "<p><strong>Total:</strong> GH₵ $total</p>";
            echo "<p><strong>Status:</strong> <strong style='color:green;'>$status</strong></p>";

            // --- Status Tracker ---
            $stages = ["Ordered"=>"🛒","On Delivery"=>"🚚","Delivered"=>"✅","Cancelled"=>"❌"];
            echo "<div class='tracker-container'>";
            foreach ($stages as $stage => $icon) {
                $class = "pending";
                if ($status == "Delivered" && $stage == "Delivered") {
                    $class = "done";
                } elseif ($status == $stage) {
                    $class = "current";
                }
                echo "<div class='tracker-step $class'>
                        <div class='circle'>$icon</div>
                        <div class='label'>$stage</div>
                      </div>";
            }
            echo "</div>";

            // --- Review Form (always shown once Delivered) ---
            if ($status == "Delivered") {
                echo "
                <div class='review-section'>
                    <h4>Leave a Review</h4>
                    <form method='POST' onsubmit='return submitReview(event, $order_id)'>
                        <label>Rating:</label>
                        <select name='rating' id='rating-$order_id' required>
                            <option value=''>Select Rating</option>
                            <option value='1'>1 ★</option>
                            <option value='2'>2 ★★</option>
                            <option value='3'>3 ★★★</option>
                            <option value='4'>4 ★★★★</option>
                            <option value='5'>5 ★★★★★</option>
                        </select><br><br>
                        <textarea name='review_text' id='review_text-$order_id' placeholder='Write your review...' required></textarea><br><br>
                        <button type='submit' class='btn-success'>Submit Review</button>
                    </form>
                    <div id='review-msg-$order_id'></div>
                </div>
                ";
            }
        } else {
            echo "<p style='color:red;'>Order not found.</p>";
        }
    } else {
        echo "<p style='color:red;'>Failed to update order status. Try again.</p>";
    }
}
?>