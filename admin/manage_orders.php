<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3 class="text-danger fw-bold">📦 Manage Orders</h3>

<?php
$res=mysqli_query($conn,"SELECT orders.*, users.name as uname, users.phone as uphone 
FROM orders 
JOIN users ON orders.user_id=users.id 
ORDER BY orders.id DESC");

while($row=mysqli_fetch_assoc($res)){
?>
<div class="card p-3 mb-3 shadow">
    <h5 class="fw-bold">Order #<?php echo $row['id']; ?> - <?php echo $row['uname']; ?></h5>
    <p><b>Phone:</b> <?php echo $row['uphone']; ?></p>
    <p><b>Total:</b> ₹<?php echo $row['total_amount']; ?></p>
    <p><b>Status:</b> <?php echo $row['status']; ?></p>
    <p><b>Delivery:</b> <?php echo $row['delivery_type']; ?></p>
    <p><b>Address:</b> <?php echo $row['house_no'].", ".$row['area'].", ".$row['city'].", ".$row['state']." - ".$row['pincode']; ?></p>

    <form method="POST" class="row g-2">
        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
        <div class="col-md-8">
            <select name="status" class="form-control">
                <option>Pending</option>
                <option>Confirmed</option>
                <option>Out For Delivery</option>
                <option>Delivered</option>
                <option>Cancelled</option>
            </select>
        </div>
        <div class="col-md-4">
            <button name="update" class="btn btn-danger w-100">Update</button>
        </div>
    </form>

    <a href="../invoice.php?order_id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm mt-2">View Invoice</a>
</div>
<?php } ?>

<?php
if(isset($_POST['update'])){
    $oid=$_POST['order_id'];
    $st=$_POST['status'];
    mysqli_query($conn,"UPDATE orders SET status='$st' WHERE id='$oid'");
    header("Location: manage_orders.php");
}
?>
</div>
