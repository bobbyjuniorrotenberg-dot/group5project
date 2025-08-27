<?php
include('config/constants.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Orders</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; color: white; text-decoration: none; border-radius: 4px; }
        .btn-receive { background-color: #28a745; }
    </style>
</head>
<body>

<h1>Track My Orders</h1>

<form method="GET" action="">
    <label>Enter Email or Phone Number:</label>
    <input type="text" name="search" placeholder="Email or Phone" required>
    <input type="submit" value="Search">
</form>
<br>

<?php
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM tbl_order WHERE customer_email LIKE '%$search%' OR customer_contact LIKE '%$search%' ORDER BY id DESC";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr><th>Order ID</th><th>Food</th><th>Qty</th><th>Status</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res)) {
            $id = $row['id'];
            $food = $row['food'];
            $qty = $row['qty'];
            $status = $row['status'];

            echo "<tr>";
            echo "<td>#".$id."</td>";
            echo "<td>".$food."</td>";
            echo "<td>".$qty."</td>";
            echo "<td>".$status."</td>";

            if ($status == "Ordered") {
                echo "<td><a class='btn btn-receive' href='mark-received.php?order_id=".$id."'>Mark as Received</a></td>";
            } else {
                echo "<td>-</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No orders found for this contact.</p>";
    }
}
?>

</body>
</html>