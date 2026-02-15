<?php include("includes/header.php"); ?>

<h3 class="fw-bold text-danger">👤 My Profile</h3>

<?php
if(!isset($_SESSION['user'])){
    echo "<div class='alert alert-danger'>❌ Please login first!</div>";
    exit;
}

$user_id = $_SESSION['user']['id'];

$res=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user=mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];

    mysqli_query($conn,"UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id='$user_id'");
    echo "<div class='alert alert-success'>✅ Profile Updated</div>";

    $res=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
    $user=mysqli_fetch_assoc($res);
    $_SESSION['user'] = $user;
}
?>

<div class="card p-3">
<form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>

    <label>Address</label>
    <textarea name="address"><?php echo $user['address']; ?></textarea>

    <button name="update" class="btn btn-danger w-100">Update</button>
</form>
</div>

<?php include("includes/footer.php"); ?>
