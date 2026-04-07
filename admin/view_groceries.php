<?php
include "../config/db.php";
checkAdmin();

// Fetch all groceries
$result = $conn->query("SELECT * FROM groceries ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grocery List | FreshBox Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f0f2f5; padding: 20px; }
.table-hover tbody tr:hover { background-color: #e8f5e9; }
img { max-width: 80px; border-radius: 8px; }
</style>
</head>
<body>

<div class="container">
    <h3 class="text-success mb-4">Grocery Items</h3>

    <a href="addgrocery.php" class="btn btn-success mb-3">Add New Grocery</a>

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-success">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($grocery = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($grocery['name']); ?></td>
                <td>
                    <?php if($grocery['image']): ?>
                        <img src="../uploads/<?php echo $grocery['image']; ?>" alt="Grocery Image">
                    <?php else: ?>
                        <small>No image</small>
                    <?php endif; ?>
                </td>
                <td>₹<?php echo number_format($grocery['price'],2); ?></td>
                <td><?php echo $grocery['stock']; ?></td>
                <td><?php echo $grocery['created_at']; ?></td>
                <td>
                    <a href="update_grocery.php?id=<?php echo $grocery['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete_grocery.php?id=<?php echo $grocery['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete(event)">Delete</a>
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
        text: "This grocery item will be deleted permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if(result.isConfirmed){
            window.location.href = url;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
