<?php
include('config/constants.php');
session_start();

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM tbl_cart WHERE id='$id'");
}
header('location:cart.php');
?>