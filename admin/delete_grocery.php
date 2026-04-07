<?php
include "../config/db.php";
checkAdmin();

// Check if ID is passed
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid grocery ID.");
}
$id = intval($_GET['id']);

// Fetch grocery item to get image name
$stmt = $conn->prepare("SELECT image FROM groceries WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Grocery item not found.");
}

$grocery = $result->fetch_assoc();

// Delete grocery from DB
$stmt = $conn->prepare("DELETE FROM groceries WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Delete image file if exists
    if ($grocery['image'] && file_exists("../uploads/" . $grocery['image'])) {
        unlink("../uploads/" . $grocery['image']);
    }
    $success = true;
} else {
    $success = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Grocery | FreshBox Admin</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if($success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Deleted!',
    text: 'Grocery item has been deleted.',
    showConfirmButton: false,
    timer: 1500
}).then(() => {
    window.location.href = 'view_groceries.php'; // redirect back to list
});
</script>
<?php else: ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: 'Failed to delete grocery item.',
    showConfirmButton: true
}).then(() => {
    window.location.href = 'view_groceries.php';
});
</script>
<?php endif; ?>

</body>
</html>
