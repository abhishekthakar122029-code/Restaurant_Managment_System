<?php include("../includes/db.php"); ?>
<?php
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2 class="text-danger fw-bold">📩 Contact Messages</h2>

    <table class="table table-bordered bg-white shadow">
        <tr class="table-danger">
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php
        $res = mysqli_query($conn,"SELECT * FROM contact_messages ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)){
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="delete_message.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <a href="dashboard.php" class="btn btn-dark">⬅ Back</a>
</div>
