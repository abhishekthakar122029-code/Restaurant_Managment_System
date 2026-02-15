<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3 class="text-danger fw-bold">➕ Add Food</h3>

<form method="POST" enctype="multipart/form-data" class="card p-3 shadow">

    <label>Food Name</label>
    <input type="text" name="food_name" class="form-control" required>

    <label class="mt-2">Price</label>
    <input type="number" name="food_price" class="form-control" required>

    <label class="mt-2">Category</label>
    <select name="category_id" class="form-control" required>
        <?php
        $cat=mysqli_query($conn,"SELECT * FROM categories WHERE status='Active'");
        while($c=mysqli_fetch_assoc($cat)){
        ?>
        <option value="<?php echo $c['id']; ?>"><?php echo $c['category_name']; ?></option>
        <?php } ?>
    </select>

    <label class="mt-2">Description</label>
    <textarea name="description" class="form-control"></textarea>

    <label class="mt-2">Food Image</label>
    <input type="file" name="food_image" class="form-control" required>

    <button name="add" class="btn btn-danger mt-3 w-100">Add Food</button>
</form>

<?php
if(isset($_POST['add'])){
    $name=$_POST['food_name'];
    $price=$_POST['food_price'];
    $cat_id=$_POST['category_id'];
    $desc=$_POST['description'];

    $img=$_FILES['food_image']['name'];
    $tmp=$_FILES['food_image']['tmp_name'];

    move_uploaded_file($tmp,"../assets/images/$img");

    mysqli_query($conn,"INSERT INTO foods(category_id,food_name,food_price,food_image,description)
    VALUES('$cat_id','$name','$price','$img','$desc')");

    echo "<div class='alert alert-success mt-3'>✅ Food Added Successfully!</div>";
}
?>
</div>
