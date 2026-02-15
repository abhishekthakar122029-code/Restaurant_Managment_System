<?php
include("../includes/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM contact_messages WHERE id='$id'");

header("Location: contact_messages.php");
?>
