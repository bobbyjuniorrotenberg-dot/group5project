<?php
include('config/constants.php');
session_start();

if(isset($_GET['food_id'])){
    $food_id = $_GET['food_id'];

    // Fetch food details
    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        $item = [
            'id' => $row['id'],
            'title' => $row['title'],
            'price' => $row['price'],
            'quantity' => 1,
            'image' => $row['image_name']
        ];

        // If cart not created
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }

        // Check if already in cart
        $found = false;
        foreach($_SESSION['cart'] as &$cart_item){
            if($cart_item['id'] == $item['id']){
                $cart_item['quantity']++;
                $found = true;
                break;
            }
        }
        if(!$found){
            $_SESSION['cart'][] = $item;
        }

        header("Location: index.php");
        exit();
    } else {
        echo "Food not found.";
    }
} else {
    echo "No food selected.";
}