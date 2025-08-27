<?php include('partials-front/menu.php'); ?>

<style>
/* Container and card styling */
.orders-container {
    margin: 20px auto;
    max-width: 800px;
}
.order-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 30px;
}
.order-card p {
    margin: 8px 0;
    font-size: 16px;
}

/* Status tracker */
.tracker-container {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 20px 0 40px;
}
.tracker-container::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 15%;
    right: 15%;
    height: 6px;
    background: #eee;
    z-index: 0;
    border-radius: 3px;
}
.tracker-step {
    text-align: center;
    position: relative;
    z-index: 1;
    flex: 1;
}
.tracker-step .circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    line-height: 50px;
    color: white;
    font-size: 24px;
    font-weight: bold;
    margin: 0 auto;
    transition: all 0.3s ease;
}
.tracker-step.done .circle {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    transform: scale(1);
}
.tracker-step.current .circle {
    background: linear-gradient(135deg, #f39c12, #f1c40f);
    transform: scale(1.2);
}
.tracker-step.pending .circle {
    background: #bdc3c7;
    transform: scale(1);
}
.tracker-step .label {
    margin-top: 10px;
    font-weight: bold;
    font-size: 14px;
    color: #555;
}
.tracker-step:hover .circle {
    transform: scale(1.3);
    cursor: pointer;
}

/* Buttons */
.btn-success {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
    transition: 0.3s;
    display: inline-block;
    border: none;
    cursor: pointer;
}
.btn-success:hover {
    transform: scale(1.1);
    background: linear-gradient(135deg, #2ecc71, #27ae60);
}

/* Form styles */
#track-form input[type="text"] {
    padding: 10px;
    width: 200px;
    margin-right: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
#track-form input[type="submit"] {
    padding: 10px 20px;
    border-radius: 5px;
    border: none;
    background-color: #3498db;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
#track-form input[type="submit"]:hover {
    background-color: #2980b9;
}

/* Review styling */
.review-section, .review-display {
    margin-top: 20px;
    padding: 15px;
    border-top: 1px solid #ddd;
}
.review-section textarea {
    width: 100%;
    height: 80px;
    border-radius: 5px;
    padding: 8px;
    border: 1px solid #ccc;
}
.review-section select {
    padding: 5px;
    border-radius: 5px;
}
.review-section button {
    margin-top: 10px;
}
</style>

<section class="food-search text-center">
    <div class="container">
        <h2>Track Orders</h2>
        <form id="track-form" method="POST" onsubmit="return validateForm()">
            <input type="text" name="customer_contact" id="customer_contact" placeholder="Enter Your Phone Number" required>
            <input type="submit" value="Track Order">
        </form>
    </div>
</section>

<script>
function validateForm() {
    let phone = document.getElementById("customer_contact").value;
    let regex = /^[0-9]{10}$/; // exactly 10 digits
    if (!regex.test(phone)) {
        alert("Phone number must be exactly 10 digits (numbers only).");
        return false;
    }
    return true;
}

function markAsReceived(orderId) {
    fetch('mark-received.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'order_id=' + orderId
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('order-card-'+orderId).innerHTML = data;
    });
}

function submitReview(e, orderId){
    e.preventDefault();
    let rating = document.getElementById('rating-'+orderId).value;
    let review = document.getElementById('review_text-'+orderId).value;

    fetch('submit-review.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'order_id='+orderId+'&rating='+rating+'&review_text='+encodeURIComponent(review)
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('review-msg-'+orderId).innerHTML = data;
        let form = document.querySelector('#review-msg-'+orderId).previousElementSibling;
        if(form) form.style.display = 'none';
    });
}
</script>

<section class="orders-container">
    <div class="container" id="orders-display">
        <?php
        if (isset($_POST['customer_contact'])) {
            $customer_contact = $_POST['customer_contact'];

            if (!ctype_digit($customer_contact) || strlen($customer_contact) != 10) {
                echo "<p style='text-align:center; color:red;'>Invalid phone number. Enter exactly 10 digits.</p>";
            } else {
                $sql = "SELECT * FROM tbl_order WHERE customer_contact='$customer_contact' ORDER BY id DESC";
                $res = mysqli_query($conn, $sql);

                if (mysqli_num_rows($res) > 0) {
                    echo "<h3 style='text-align:center; margin-bottom:30px;'>Your Orders</h3>";

                    while ($row = mysqli_fetch_assoc($res)) {
                        $order_id = $row['id'];
                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $total = $row['total'];
                        $status = $row['status'];

                        echo "<div class='order-card' id='order-card-$order_id'>";
                        echo "<p><strong>Food:</strong> $food</p>";
                        echo "<p><strong>Price:</strong> GH₵ $price</p>";
                        echo "<p><strong>Quantity:</strong> $qty</p>";
                        echo "<p><strong>Total:</strong> GH₵ $total</p>";
                        echo "<p><strong>Status:</strong> <strong>$status</strong></p>";

                        // Tracker
                        $stages = ["Ordered"=>"🛒","On Delivery"=>"🚚","Delivered"=>"✅","Cancelled"=>"❌"];
                        echo "<div class='tracker-container'>";
                        foreach($stages as $stage => $icon){
                            $class = "pending";
                            if ($stage == "Delivered" && $status == "Delivered") $class = "done";
                            if ($status == $stage) $class = "current";
                            echo "<div class='tracker-step $class'>
                                    <div class='circle'>$icon</div>
                                    <div class='label'>$stage</div>
                                  </div>";
                        }
                        echo "</div>";

                        // Mark as received
                        if($status=="Ordered") {
                            echo "<button class='btn-success' onclick='markAsReceived($order_id)'>Mark as Received</button>";
                        }

                        

                        // Review form & display
                        if($status=="Delivered") {
                            $checkReview = "SELECT * FROM tbl_review WHERE order_id=$order_id ORDER BY created_at DESC";
                            $resReview = mysqli_query($conn, $checkReview);

                            if(mysqli_num_rows($resReview) > 0){
                                echo "<div class='review-display'><h4>Your Review:</h4>";
                                while($reviewRow = mysqli_fetch_assoc($resReview)){
                                    $stars = str_repeat("★", $reviewRow['rating']) . str_repeat("☆", 5 - $reviewRow['rating']);
                                    $text = htmlspecialchars($reviewRow['review_text']);
                                    echo "<p><strong>Rating:</strong> $stars<br><strong>Comment:</strong> $text</p>";
                                }
                                echo "</div>";
                            } else {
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
                        }

                        echo "</div>"; // order-card
                    }
                } else {
                    echo "<p style='text-align:center; color:red;'>No orders found for that phone number.</p>";
                }
            }
        }
        ?>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>