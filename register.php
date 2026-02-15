<?php include("includes/header.php"); ?>

<h3 class="text-danger fw-bold">📝 Register</h3>

<div class="card p-3">
<form method="POST">
    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
    <input type="email" name="email" class="form-control mt-2" placeholder="Email" required>
    <input type="text" name="phone" class="form-control mt-2" placeholder="Phone" required>
    <input type="password" name="password" class="form-control mt-2" placeholder="Password" required>
    <button name="register" class="btn btn-danger w-100 mt-3">Register</button>
</form>
</div>

<?php
if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $pass=$_POST['password'];

    $q=mysqli_query($conn,"INSERT INTO users(name,email,phone,password) VALUES('$name','$email','$phone','$pass')");
    if($q){
        echo "<div class='alert alert-success mt-2'>✅ Registered Successfully! <a href='login.php'>Login</a></div>";
    } else {
        echo "<div class='alert alert-danger mt-2'>❌ Email already exists!</div>";
    }
}
?>

<?php include("includes/footer.php"); ?>
