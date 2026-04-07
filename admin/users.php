<?php
include "../config/db.php";
checkAdmin();

// Handle delete user via GET (id)
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $user_id = intval($_GET['delete_id']);

    // Delete user
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $delete_success = true;
    } else {
        $delete_success = false;
    }
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users | FreshBox Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f0f2f5; padding: 20px; }
.table-hover tbody tr:hover { background-color: #e8f5e9; }
</style>
</head>
<body>

<div class="container">
    <h3 class="text-success mb-4">Registered Users</h3>

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-success">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Registered At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($user = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo $user['created_at']; ?></td>
                <td>
                    <a href="users.php?delete_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete(event)">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(e){
    e.preventDefault();
    const url = e.currentTarget.href;

    Swal.fire({
        title: 'Are you sure?',
        text: "This user will be deleted permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<?php if(isset($delete_success)): ?>
<script>
Swal.fire({
    icon: '<?php echo $delete_success ? "success" : "error"; ?>',
    title: '<?php echo $delete_success ? "Deleted!" : "Oops!"; ?>',
    text: '<?php echo $delete_success ? "User has been deleted." : "Failed to delete user."; ?>',
    timer: 1500,
    showConfirmButton: false
});
</script>
<?php endif; ?>

</body>
</html>
