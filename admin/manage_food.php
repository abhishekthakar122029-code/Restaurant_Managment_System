<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3 class="text-danger fw-bold">🍔 Manage Food</h3>

<table class="table table-bordered bg-white shadow">
    <tr class="table-danger">
        <th>ID</th>
        <th>Food</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php
    $res=mysqli_query($conn,"SELECT * FROM foods ORDER BY id DESC");
    while($row=mysqli_fetch_assoc($res)){
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['food_name']; ?></td>
        <td>₹<?php echo $row['food_price']; ?></td>
        <td><img src="../assets/images/<?php echo $row['food_image']; ?>" width="80"></td>
        <td>
            <a href="edit_food.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="delete_food.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<a href="dashboard.php" class="btn btn-dark">⬅ Back</a>

</div>
