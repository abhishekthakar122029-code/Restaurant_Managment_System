<?php include("includes/header.php"); ?>

<h3 class="fw-bold text-danger">🛒 Your Cart</h3>

<?php
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_POST['add_cart'])){
    $food_id = $_POST['food_id'];

    if(isset($_SESSION['cart'][$food_id])){
        $_SESSION['cart'][$food_id] += 1;
    }else{
        $_SESSION['cart'][$food_id] = 1;
    }

    echo "<div class='alert alert-success'>✅ Added to cart!</div>";
}

if(isset($_GET['remove'])){
    $rid = $_GET['remove'];
    unset($_SESSION['cart'][$rid]);
    header("Location: cart.php");
}

$total = 0;

if(empty($_SESSION['cart'])){
    echo "<div class='alert alert-warning'>Cart is empty!</div>";
} else {
?>

<table class="table table-bordered bg-white shadow">
    <tr class="table-danger">
        <th>Food</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php
    foreach($_SESSION['cart'] as $food_id => $qty){
        $res=mysqli_query($conn,"SELECT * FROM foods WHERE id='$food_id'");
        $food=mysqli_fetch_assoc($res);

        $price = $food['food_price'];
        $sub = $price * $qty;
        $total += $sub;
    ?>
    <tr>
        <td><?php echo $food['food_name']; ?></td>
        <td>₹<?php echo $price; ?></td>
        <td><?php echo $qty; ?></td>
        <td>₹<?php echo $sub; ?></td>
        <td><a href="cart.php?remove=<?php echo $food_id; ?>" class="btn btn-sm btn-danger">Remove</a></td>
    </tr>
    <?php } ?>
</table>

<h4 class="fw-bold">Total Amount: ₹<?php echo $total; ?></h4>

<a href="checkout.php" class="btn btn-success">✅ Checkout</a>

<?php } ?>

<?php include("includes/footer.php"); ?>
