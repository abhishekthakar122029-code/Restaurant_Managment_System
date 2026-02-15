<?php
include("../includes/db.php");
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM foods WHERE id='$id'");
header("Location: manage_food.php");
?>
