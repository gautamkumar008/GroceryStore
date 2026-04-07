<?php
    include "../config/db.php";
    checkAdmin();

    $msg = "";
    $success = false;

    // Get grocery ID from URL
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("Invalid grocery ID.");
    }
    $id = intval($_GET['id']);

    // Fetch current grocery data
    $stmt = $conn->prepare("SELECT * FROM groceries WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Grocery item not found.");
    }

    $grocery = $result->fetch_assoc();

    // Handle form submission
    if (isset($_POST['update_grocery'])) {
        $price = trim($_POST['price']);
        $stock = trim($_POST['stock']);

        if (!is_numeric($price) || !is_numeric($stock)) {
            $msg = "Price and stock must be numeric values.";
        } else {
            $image_name = $grocery['image']; // Keep old image by default

            // Handle new image upload
            if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
                $img_name = $_FILES['image']['name'];
                $tmp_name = $_FILES['image']['tmp_name'];
                $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','webp'];

                if (in_array($ext, $allowed)) {
                    $new_name = time() . "_" . rand(1000,9999) . "." . $ext;
                    $upload_path = "../uploads/" . $new_name;

                    if (move_uploaded_file($tmp_name, $upload_path)) {
                        // Delete old image if exists
                        if ($grocery['image'] && file_exists("../uploads/".$grocery['image'])) {
                            unlink("../uploads/".$grocery['image']);
                        }
                        $image_name = $new_name;
                    } else {
                        $msg = "Failed to upload new image.";
                    }
                } else {
                    $msg = "Invalid image type. Allowed: jpg, jpeg, png, webp.";
                }
            }

            // Update DB if no errors
            if ($msg == "") {
                $stmt = $conn->prepare("UPDATE groceries SET price=?, stock=?, image=? WHERE id=?");
                $stmt->bind_param("disi", $price, $stock, $image_name, $id);

                if ($stmt->execute()) {
                    $success = true;
                    // Refresh grocery data
                    $grocery['price'] = $price;
                    $grocery['stock'] = $stock;
                    $grocery['image'] = $image_name;
                } else {
                    $msg = "Failed to update grocery.";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Grocery | FreshBox Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f0f2f5; padding-top: 50px; min-height: 100vh; }
.card { border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.2); }
img { max-width: 100px; margin-bottom: 10px; border-radius: 8px; }
</style>
</head>
<body>

<div class="container">
    <div class="card mx-auto p-4" style="max-width:600px;">
        <h3 class="text-center mb-4 text-success">Update Grocery Item</h3>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Grocery Name</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($grocery['name']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <?php if($grocery['image']): ?>
                    <img src="../uploads/<?php echo $grocery['image']; ?>" alt="Grocery Image">
                <?php else: ?>
                    <small>No image uploaded</small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Change Image (Optional)</label>
                <input type="file" name="image" class="form-control" id="image" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" id="price" value="<?php echo $grocery['price']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock Quantity</label>
                <input type="number" name="stock" class="form-control" id="stock" value="<?php echo $grocery['stock']; ?>" required>
            </div>

            <button type="submit" name="update_grocery" class="btn btn-success w-100">Update Grocery</button>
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
Swal.fire({ icon: 'success', title: 'Grocery Updated!', showConfirmButton: false, timer: 1500 });
</script>
<?php endif; ?>

</body>
</html>
