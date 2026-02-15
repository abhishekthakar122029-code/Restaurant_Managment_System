<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2 class="text-danger fw-bold">✅ Admin Dashboard</h2>

    <a href="add_food.php" class="btn btn-success">➕ Add Food</a>
    <a href="manage_food.php" class="btn btn-primary">🍔 Manage Food</a>
    <a href="manage_orders.php" class="btn btn-warning">📦 Manage Orders</a>
    <a href="contact_messages.php" class="btn btn-info">📩 Contact Messages</a>
    <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
</div>
