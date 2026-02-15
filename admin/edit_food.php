<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$id = $_GET['id'];
$res=mysqli_query($conn,"SELECT * FROM foods WHERE id='$id'");
$row=mysqli_fetch_assoc($res);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3 class="text-danger fw-bold">✏ Edit Food</h3>

<form method="POST" enctype="multipart/form-data" class="card p-3 shadow">

    <label>Food Name</label>
    <input type="text" name="food_name" value="<?php echo $row['food_name']; ?>" class="form-control" required>

    <label class="mt-2">Price</label>
    <input type="number" name="food_price" value="<?php echo $row['food_price']; ?>" class="form-control" required>

    <label class="mt-2">Description</label>
    <textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>

    <label class="mt-2">New Image (Optional)</label>
    <input type="file" name="food_image" class="form-control">

    <button name="update" class="btn btn-danger mt-3 w-100">Update Food</button>
</form>

<?php
if(isset($_POST['update'])){
    $name=$_POST['food_name'];
    $price=$_POST['food_price'];
    $desc=$_POST['description'];

    if($_FILES['food_image']['name']!=""){
        $img=$_FILES['food_image']['name'];
        $tmp=$_FILES['food_image']['tmp_name'];
        move_uploaded_file($tmp,"../assets/images/$img");

        mysqli_query($conn,"UPDATE foods SET food_name='$name', food_price='$price', description='$desc', food_image='$img' WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE foods SET food_name='$name', food_price='$price', description='$desc' WHERE id='$id'");
    }

    echo "<div class='alert alert-success mt-3'>✅ Food Updated!</div>";
}
?>
</div>
