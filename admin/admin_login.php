<?php include("../includes/db.php"); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="text-center text-danger fw-bold">🔐 Admin Login</h3>

        <form method="POST">
            <input type="text" name="username" class="form-control mt-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mt-2" placeholder="Password" required>
            <button name="login" class="btn btn-danger w-100 mt-3">Login</button>
        </form>

        <?php
        if(isset($_POST['login'])){
            $u=$_POST['username'];
            $p=$_POST['password'];

            $res=mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
            if(mysqli_num_rows($res)>0){
                $_SESSION['admin']=true;
                header("Location: dashboard.php");
            }else{
                echo "<div class='alert alert-danger mt-2'>❌ Wrong admin details!</div>";
            }
        }
        ?>
    </div>
</div>
