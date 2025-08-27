<?php include('partials-front/menu.php'); ?>

<style>
/* Food Menu Styles */
.food-menu-box {
    border: 1px solid #eee;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}
.food-menu-img img {
    max-width: 100%;
    border-radius: 10px;
}
.food-menu-desc h4 {
    margin-top: 0;
}
.food-price {
    font-weight: bold;
}

/* Reviews Styles */
.star-rating {
    display: inline-block;
    font-size: 18px;
    color: #ccc;
    margin-bottom: 5px;
}
.star-rating .filled {
    color: #f39c12; /* gold stars */
}
.food-review {
    border-top: 1px solid #eee;
    padding: 10px 0;
}
.food-review p {
    margin: 5px 0;
    font-size: 14px;
    color: #555;
}
.food-average-rating {
    font-weight: bold;
    margin-bottom: 10px;
}

/* Review Tab */
.review-tab {
    margin-top: 15px;
}
.review-tab button {
    background-color: #3498db;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
.review-tab button:hover {
    background-color: #2980b9;
}
.review-content {
    display: none;
    margin-top: 10px;
    border-top: 1px solid #eee;
    padding-top: 10px;
}
</style>

<script>
function toggleReviews(foodId) {
    let content = document.getElementById('reviews-' + foodId);
    if(content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
    } else {
        content.style.display = 'none';
    }
}
</script>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>

<?php
if(isset($_SESSION['order'])) {
    echo $_SESSION['order'];
    unset($_SESSION['order']);
} 
?>

<!-- Categories Section -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>
        <?php
        $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
        $res = mysqli_query($conn, $sql);
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];
                ?>
                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php
                        if($image_name==""){
                            echo "<div class='error'>Image not Available</div>";
                        } else {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="category-img-front">
                            <?php
                        }
                        ?>
                        <h3 class="float-text text-white"><?php echo $title; ?></h3>
                    </div>
                </a>
                <?php
            }
        } else {
            echo "<div class='error'>Category not Added.</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>
</section>

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>
        <?php
        $sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
        $res2 = mysqli_query($conn, $sql2);
        if(mysqli_num_rows($res2) > 0){
            while($row = mysqli_fetch_assoc($res2)){
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>

                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php
                        if($image_name==""){
                            echo "<div class='error'>Image not available.</div>";
                        } else {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                            <?php
                        }
                        ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo $title; ?></h4>
                        <p class="food-price">¢<?php echo $price; ?></p>
                        <p class="food-detail"><?php echo $description; ?></p>
                        <br>
                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                        <a href="add-to-cart.php?food_id=<?php echo $id; ?>" class="btn">Add to Cart</a>

                        <!-- Reviews Section with Tab -->
                        <?php
                        $sqlReview = "SELECT r.rating, r.review_text 
                                      FROM tbl_review r
                                      JOIN tbl_order o ON r.order_id = o.id
                                      WHERE o.food = '$title'
                                      ORDER BY r.created_at DESC";
                        $resReview = mysqli_query($conn, $sqlReview);
                        $reviewCount = mysqli_num_rows($resReview);
                        $totalRating = 0;
                        if($reviewCount > 0){
                            while($r = mysqli_fetch_assoc($resReview)){
                                $totalRating += $r['rating'];
                            }
                            $avgRating = round($totalRating/$reviewCount,1);
                        }
                        ?>
                        <div class="review-tab">
                            <button onclick="toggleReviews(<?php echo $id; ?>)">
                                View Reviews (<?php echo $reviewCount; ?>)
                            </button>
                            <div class="review-content" id="reviews-<?php echo $id; ?>">
                                <?php
                                if($reviewCount > 0){
                                    echo "<div class='food-average-rating'><strong>Average Rating:</strong> $avgRating / 5 ($reviewCount reviews)</div>";
                                    mysqli_data_seek($resReview, 0);
                                    while($r = mysqli_fetch_assoc($resReview)){
                                        $rating = $r['rating'];
                                        $text = htmlspecialchars($r['review_text']);
                                        echo "<div class='food-review'>";
                                        echo "<div class='star-rating'>";
                                        for($i=1;$i<=5;$i++){
                                            echo ($i <= $rating) ? "<span class='filled'>&#9733;</span>" : "<span>&#9733;</span>";
                                        }
                                        echo "</div>";
                                        echo "<p>$text</p>";
                                        echo "</div>";
                                    }
                                } else {
                                    echo "<p>No reviews yet for this item.</p>";
                                }
                                ?>
                            </div>
                        </div>
                        <!-- End of Reviews Tab -->

                    </div>
                </div>

                <?php
            }
        } else {
            echo "<div class='error'>Food not available.</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>

    <p class="text-center">
        <a href="#">See All Foods</a>
    </p>
</section>

<?php include('partials-front/footer.php'); ?>