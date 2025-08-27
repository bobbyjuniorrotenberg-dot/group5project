<?php include('partials-front/menu.php'); ?>

<style>
/* --- Your existing food review styles --- */
.star-rating { display: inline-block; font-size: 18px; color: #ccc; line-height: 1; vertical-align: middle; }
.star-rating .filled { color: #f39c12; }
.food-review { border-top: 1px solid #eee; padding: 10px 0; }
.food-review p { margin: 5px 0; font-size: 14px; color: #555; }
.food-average-rating { font-weight: bold; margin: 8px 0 10px; }
.review-tab { margin-top: 10px; }
.review-tab button { background-color: #3498db; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-weight: 600; }
.review-tab button:hover { background-color: #2980b9; }
.review-content { display: none; margin-top: 10px; border-top: 1px solid #eee; padding-top: 10px; }
</style>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
        <form action="" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit-search" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        // Decide whether to search or display all
        if(isset($_POST['submit-search'])){
            $search = mysqli_real_escape_string($conn, $_POST['search']);
            $sql = "SELECT * FROM tbl_food WHERE active='Yes' AND title LIKE '%$search%'";
        } else {
            $sql = "SELECT * FROM tbl_food WHERE active='Yes'";
        }

        $res = mysqli_query($conn, $sql);

        if($res && mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                $id          = (int)$row['id'];
                $title       = $row['title'];
                $description = $row['description'];
                $price       = $row['price'];
                $image_name  = $row['image_name'];
                $safeTitle   = mysqli_real_escape_string($conn, $title);

                // Reviews aggregate
                $sqlAgg = "SELECT COUNT(*) AS cnt, AVG(r.rating) AS avg_rating
                           FROM tbl_review r
                           JOIN tbl_order o ON r.order_id = o.id
                           WHERE o.food='$safeTitle'";
                $resAgg = mysqli_query($conn, $sqlAgg);
                $reviewCount = 0; $avgRating = 0;
                if($resAgg && ($agg = mysqli_fetch_assoc($resAgg))){
                    $reviewCount = (int)$agg['cnt'];
                    $avgRating = $agg['avg_rating'] !== null ? round($agg['avg_rating'],1) : 0;
                }

                // Individual reviews
                $sqlReviews = "SELECT r.rating, r.review_text, r.created_at
                               FROM tbl_review r
                               JOIN tbl_order o ON r.order_id = o.id
                               WHERE o.food='$safeTitle'
                               ORDER BY r.created_at DESC";
                $resReviews = mysqli_query($conn, $sqlReviews);
                ?>

                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php
                        if($image_name==""){ echo "<div class='error'>Image not available.</div>"; }
                        else{ ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo htmlspecialchars($title); ?>" class="img-responsive img-curve">
                        <?php } ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo htmlspecialchars($title); ?></h4>
                        <p class="food-price">¢<?php echo htmlspecialchars($price); ?></p>
                        <p class="food-detail"><?php echo htmlspecialchars($description); ?></p>
                        <br>

                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                        <a href="add-to-cart.php?food_id=<?php echo $id; ?>" class="btn">Add to Cart</a>

                        <!-- Reviews Tab -->
                        <div class="review-tab">
                            <button type="button" onclick="toggleReviews(<?php echo $id; ?>)">
                                View Reviews (<?php echo $reviewCount; ?>)
                            </button>
                        </div>
                        <div class="review-content" id="reviews-<?php echo $id; ?>">
                            <?php
                            if($reviewCount>0){
                                echo "<div class='food-average-rating'>Average Rating: {$avgRating}/5 ";
                                $rounded = (int)round($avgRating);
                                echo "<span class='star-rating'>";
                                for($s=1;$s<=5;$s++){ echo $s<=$rounded?"<span class='filled'>&#9733;</span>":"<span>&#9733;</span>"; }
                                echo "</span></div>";

                                if($resReviews && mysqli_num_rows($resReviews)>0){
                                    while($rv = mysqli_fetch_assoc($resReviews)){
                                        $rating = (int)$rv['rating'];
                                        $text   = htmlspecialchars($rv['review_text']);
                                        echo "<div class='food-review'><div class='star-rating'>";
                                        for($i=1;$i<=5;$i++){ echo $i<=$rating?"<span class='filled'>&#9733;</span>":"<span>&#9733;</span>"; }
                                        echo "</div>"; if($text!==''){ echo "<p>$text</p>"; } echo "</div>";
                                    }
                                }
                            } else { echo "<p>No reviews yet for this food.</p>"; }
                            ?>
                        </div>
                    </div>
                </div>

                <?php
            }
        } else { echo "<div class='error'>Food not available.</div>"; }
        ?>

        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

<script>
function toggleReviews(foodId){
    var el=document.getElementById('reviews-'+foodId);
    if(!el) return;
    el.style.display = (el.style.display==='block')?'none':'block';
}
</script>