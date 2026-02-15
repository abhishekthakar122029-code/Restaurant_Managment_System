<?php include("includes/header.php"); ?>

<h3 class="text-danger fw-bold">🔑 Login</h3>

<div class="card p-3">
<form method="POST">
    <input type="email" name="email" class="form-control" placeholder="Email" required>
    <input type="password" name="password" class="form-control mt-2" placeholder="Password" required>
    <button name="login" class="btn btn-danger w-100 mt-3">Login</button>
</form>
</div>

<?php
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($res)>0){
        $_SESSION['user']=mysqli_fetch_assoc($res);
        header("Location: menu.php");
    }else{
        echo "<div class='alert alert-danger mt-2'>❌ Invalid login!</div>";
    }
}
?>

<?php include("includes/footer.php"); ?>
