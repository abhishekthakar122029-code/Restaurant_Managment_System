<?php
$conn = mysqli_connect("localhost","root","","rms100_db");

if(!$conn){
    die("Database Error: ".mysqli_connect_error());
}

session_start();
?>
