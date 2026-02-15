<?php include("includes/header.php"); ?>

<h3 class="fw-bold text-danger">🍽 Food Menu</h3>

<!-- ✅ Search + Category Filter -->
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search Food..."
               value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    </div>

    <div class="col-md-4">
        <select name="category" class="form-control">
            <option value="">All Categories</option>
            <?php
            $cat = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active'");
            while($c = mysqli_fetch_assoc($cat)){
            ?>
                <option value="<?php echo $c['id']; ?>"
                    <?php if(isset($_GET['category']) && $_GET['category']==$c['id']) echo "selected"; ?>>
                    <?php echo $c['category_name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-danger w-100">Filter</button>
    </div>

    <div class="col-md-2">
        <a href="menu.php" class="btn btn-dark w-100">Reset</a>
    </div>
</form>

<!-- ✅ FOOD SECTION -->
<div class="row">
<?php
$search = isset($_GET['search']) ? $_GET['search'] : "";
$category = isset($_GET['category']) ? $_GET['category'] : "";

$query = "SELECT * FROM foods WHERE status='Available'";

if($search != ""){
    $query .= " AND food_name LIKE '%$search%'";
}

if($category != ""){
    $query .= " AND category_id = '$category'";
}

$res = mysqli_query($conn, $query);

if(mysqli_num_rows($res) > 0){
while($row = mysqli_fetch_assoc($res)){
?>
    <div class="col-md-3 mb-4">
        <div class="card p-2">
            <img src="assets/images/<?php echo $row['food_image']; ?>" class="food-img w-100">
            <h5 class="mt-2"><?php echo $row['food_name']; ?></h5>
            <p class="text-success fw-bold">₹<?php echo $row['food_price']; ?></p>

            <form method="POST" action="cart.php">
                <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                <button name="add_cart" class="btn btn-danger w-100">Add to Cart</button>
            </form>
        </div>
    </div>
<?php
}
}else{
    echo "<div class='alert alert-warning'>❌ No Food Found!</div>";
}
?>
</div>

<!-- ✅ DRINKS SECTION (Separate) -->
<hr>
<h3 class="fw-bold text-danger mt-4">🥤 Drinks</h3>

<div class="row">
<?php
$drinkCat = mysqli_query($conn,"SELECT id FROM categories WHERE category_name='Drinks' LIMIT 1");

if(mysqli_num_rows($drinkCat) > 0){
    $drinkRow = mysqli_fetch_assoc($drinkCat);
    $drinkId = $drinkRow['id'];

    $drinkRes = mysqli_query($conn,"SELECT * FROM foods WHERE category_id='$drinkId' AND status='Available'");

    if(mysqli_num_rows($drinkRes) > 0){
        while($row = mysqli_fetch_assoc($drinkRes)){
?>
            <div class="col-md-3 mb-4">
                <div class="card p-2">
                    <img src="assets/images/<?php echo $row['food_image']; ?>" class="food-img w-100">
                    <h5 class="mt-2"><?php echo $row['food_name']; ?></h5>
                    <p class="text-success fw-bold">₹<?php echo $row['food_price']; ?></p>

                    <form method="POST" action="cart.php">
                        <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                        <button name="add_cart" class="btn btn-danger w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
<?php
        }
    } else {
        echo "<div class='alert alert-warning'>No Drinks Available!</div>";
    }
} else {
    echo "<div class='alert alert-danger'>❌ Drinks Category Not Found! Please add Drinks category in database.</div>";
}
?>
</div>

<?php include("includes/footer.php"); ?>
