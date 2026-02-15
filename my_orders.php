<?php include("includes/header.php"); ?>

<h3 class="fw-bold text-danger">📦 My Orders</h3>

<?php
if(!isset($_SESSION['user'])){
    echo "<div class='alert alert-danger'>❌ Please login first!</div>";
    exit;
}

$user_id = $_SESSION['user']['id'];

$res=mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");

while($row=mysqli_fetch_assoc($res)){
?>
<div class="card p-3 mb-3">
    <h5 class="fw-bold">Order #<?php echo $row['id']; ?></h5>
    <p><b>Total:</b> ₹<?php echo $row['total_amount']; ?></p>
    <p><b>Status:</b> <?php echo $row['status']; ?></p>
    <p><b>Ordered On:</b> <?php echo $row['ordered_at']; ?></p>

    <a href="invoice.php?order_id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">View Invoice</a>
</div>
<?php } ?>

<?php include("includes/footer.php"); ?>
