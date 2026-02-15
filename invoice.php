<?php include("includes/header.php"); ?>

<?php
if(!isset($_GET['order_id'])){
    echo "<div class='alert alert-danger'>Order not found!</div>";
    exit;
}

$order_id = $_GET['order_id'];

$orderRes = mysqli_query($conn,"SELECT * FROM orders WHERE id='$order_id'");
$order = mysqli_fetch_assoc($orderRes);

$userRes = mysqli_query($conn,"SELECT * FROM users WHERE id='".$order['user_id']."'");
$user = mysqli_fetch_assoc($userRes);
?>

<div class="card p-4">
    <h2 class="text-danger fw-bold">🧾 Invoice</h2>
    <p><b>Order ID:</b> <?php echo $order['id']; ?></p>
    <p><b>Customer:</b> <?php echo $user['name']; ?></p>
    <p><b>Phone:</b> <?php echo $user['phone']; ?></p>
    <p><b>Email:</b> <?php echo $user['email']; ?></p>

    <hr>

    <p><b>Delivery Type:</b> <?php echo $order['delivery_type']; ?></p>
    <p><b>Address:</b> <?php echo $order['house_no'].", ".$order['area'].", ".$order['city'].", ".$order['state']." - ".$order['pincode']; ?></p>
    <p><b>Payment:</b> <?php echo $order['payment_mode']; ?></p>
    <p><b>Status:</b> <?php echo $order['status']; ?></p>

    <hr>

    <h4>Food Items</h4>
    <table class="table table-bordered">
        <tr class="table-danger">
            <th>Food</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>

        <?php
        $items=mysqli_query($conn,"SELECT order_items.*, foods.food_name 
        FROM order_items 
        JOIN foods ON order_items.food_id = foods.id
        WHERE order_items.order_id='$order_id'");

        while($it=mysqli_fetch_assoc($items)){
        ?>
        <tr>
            <td><?php echo $it['food_name']; ?></td>
            <td><?php echo $it['qty']; ?></td>
            <td>₹<?php echo $it['price']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h4 class="text-success fw-bold">Total: ₹<?php echo $order['total_amount']; ?></h4>

    <button onclick="window.print()" class="btn btn-dark mt-2">🖨 Print Invoice</button>
</div>

<?php include("includes/footer.php"); ?>
