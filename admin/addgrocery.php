<?php
include "../config/db.php";
checkAdmin();

$msg = "";
$success = false;

// Handle form submission
if (isset($_POST['add_grocery'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $stock = trim($_POST['stock']);

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $img_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext, $allowed)){
            // Generate unique filename
            $new_name = time() . "_" . rand(1000,9999) . "." . $ext;
            $upload_path = "../uploads/" . $new_name;

            if(!move_uploaded_file($tmp_name, $upload_path)){
                $msg = "Failed to upload image.";
            }
        } else {
            $msg = "Invalid image type. Allowed: jpg, jpeg, png, webp.";
        }
    } else {
        $new_name = NULL; // No image uploaded
    }

    // Validation
    if ($msg == "" && ($name == "" || $price == "" || !is_numeric($price) || !is_numeric($stock))) {
        $msg = "Please fill all fields correctly.";
    }

    // Insert into DB if no errors
    if ($msg == "") {
        $stmt = $conn->prepare("INSERT INTO groceries (name, price, description, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsis", $name, $price, $description, $stock, $new_name);

        if($stmt->execute()){
            $success = true;
        } else {
            $msg = "Failed to add grocery. Try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Grocery | FreshBox Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f0f2f5; min-height: 100vh; padding-top: 50px; }
.card { border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.2); }
</style>
</head>
<body>

<div class="container">
    <div class="card mx-auto p-4" style="max-width:600px;">
        <h3 class="text-center mb-4 text-success">Add Grocery Item</h3>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Grocery Name</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="e.g., Apples" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" id="price" placeholder="e.g., 99.99" required>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock Quantity</label>
                <input type="number" name="stock" class="form-control" id="stock" placeholder="e.g., 50" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" class="form-control" id="description" rows="3" placeholder="Enter grocery description"></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Upload Image</label>
                <input type="file" name="image" class="form-control" id="image" accept="image/*">
            </div>
            <button type="submit" name="add_grocery" class="btn btn-success w-100">Add Grocery</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if($msg != ""): ?>
<script>
Swal.fire({ icon: 'error', title: 'Oops...', text: '<?php echo $msg; ?>' });
</script>
<?php endif; ?>

<?php if($success): ?>
<script>
Swal.fire({ icon: 'success', title: 'Grocery Added!', showConfirmButton: false, timer: 1500 })
.then(() => { window.location.href = 'view_groceries.php'; });
</script>
<?php endif; ?>

</body>
</html>
