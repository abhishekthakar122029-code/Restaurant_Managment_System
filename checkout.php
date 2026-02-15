<?php include("includes/header.php"); ?>

<h3 class="fw-bold text-danger">✅ Checkout</h3>

<?php
if(!isset($_SESSION['user'])){
    echo "<div class='alert alert-danger'>❌ Please Login First!</div>";
    exit;
}

if(empty($_SESSION['cart'])){
    echo "<div class='alert alert-warning'>Cart is empty!</div>";
    exit;
}

$total=0;
foreach($_SESSION['cart'] as $food_id=>$qty){
    $res=mysqli_query($conn,"SELECT * FROM foods WHERE id='$food_id'");
    $food=mysqli_fetch_assoc($res);
    $total += $food['food_price'] * $qty;
}
?>

<div class="card p-3">
<form method="POST">
    <label class="fw-bold">Delivery Type</label>
    <select name="delivery_type" class="form-control" required>
        <option value="Home Delivery">Home Delivery</option>
        <option value="Pickup">Pickup</option>
    </select>

    <label class="fw-bold mt-2">House No / Building</label>
    <input type="text" name="house_no" class="form-control" required>

    <label class="fw-bold mt-2">Area / Street</label>
    <input type="text" name="area" class="form-control" required>

    <label class="fw-bold mt-2">City</label>
    <input type="text" name="city" class="form-control" required>

    <label class="fw-bold mt-2">State</label>
    <input type="text" name="state" class="form-control" required>

    <label class="fw-bold mt-2">Pincode</label>
    <input type="text" name="pincode" class="form-control" required>

    <label class="fw-bold mt-2">Payment Mode</label>
    <select name="payment_mode" class="form-control" required>
        <option value="COD">Cash On Delivery</option>
        <option value="Online">Online (Dummy)</option>
    </select>

    <h4 class="mt-3 text-success fw-bold">Total Payable: ₹<?php echo $total; ?></h4>

    <button name="place_order" class="btn btn-danger w-100 mt-2">✅ Place Order</button>
</form>
</div>

<?php
if(isset($_POST['place_order'])){
    $user_id = $_SESSION['user']['id'];

    $delivery_type=$_POST['delivery_type'];
    $house_no=$_POST['house_no'];
    $area=$_POST['area'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $pincode=$_POST['pincode'];
    $payment_mode=$_POST['payment_mode'];

    mysqli_query($conn,"INSERT INTO orders(user_id,total_amount,delivery_type,house_no,area,city,state,pincode,payment_mode)
    VALUES('$user_id','$total','$delivery_type','$house_no','$area','$city','$state','$pincode','$payment_mode')");

    $order_id = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $food_id=>$qty){
        $res=mysqli_query($conn,"SELECT * FROM foods WHERE id='$food_id'");
        $food=mysqli_fetch_assoc($res);

        $price = $food['food_price'];

        mysqli_query($conn,"INSERT INTO order_items(order_id,food_id,qty,price)
        VALUES('$order_id','$food_id','$qty','$price')");
    }

    $_SESSION['cart'] = [];

    echo "<div class='alert alert-success mt-3'>✅ Order Placed Successfully!</div>";
    echo "<a href='invoice.php?order_id=$order_id' class='btn btn-success'>🧾 View Invoice</a>";
}
?>

<?php include("includes/footer.php"); ?>
