<?php
include "../config/db.php";
checkAdmin();

// Handle order status change
if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $action = $_GET['action'];

    // Only allow valid actions
    if (in_array($action, ['Accepted', 'Cancelled', 'Completed'])) {
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si", $action, $order_id);
        $stmt->execute();
    }
}

// Fetch all orders
$orders = $conn->query("
    SELECT o.*, u.name AS user_name, u.email AS user_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders | FreshBox Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f0f2f5; padding: 20px; }
.table-hover tbody tr:hover { background-color: #e8f5e9; }
.badge-status { padding: 0.5em 0.7em; font-size: 0.9em; }
</style>
</head>
<body>

<div class="container">
    <h3 class="text-success mb-4">Orders</h3>

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-success">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Email</th>
                <th>Total Price</th>
                <th>Address</th>
                <th>Status</th>
                <th>Placed At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($order = $orders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                <td>₹<?php echo number_format($order['total_price'],2); ?></td>
                <td><?php echo htmlspecialchars($order['address']); ?></td>
                <td>
                    <?php
                    $status_class = match($order['status']){
                        'Pending' => 'bg-warning text-dark',
                        'Accepted' => 'bg-primary text-white',
                        'Cancelled' => 'bg-danger text-white',
                        'Completed' => 'bg-success text-white'
                    };
                    ?>
                    <span class="badge badge-status <?php echo $status_class; ?>"><?php echo $order['status']; ?></span>
                </td>
                <td><?php echo $order['created_at']; ?></td>
                <td>
                    <?php if($order['status'] === 'Pending'): ?>
                        <a href="orders.php?action=Accepted&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary" onclick="return confirmAction(event,'accept')">Accept</a>
                        <a href="orders.php?action=Cancelled&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmAction(event,'cancel')">Cancel</a>
                    <?php elseif($order['status'] === 'Accepted'): ?>
                        <a href="orders.php?action=Completed&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-success" onclick="return confirmAction(event,'complete')">Complete</a>
                    <?php else: ?>
                        <small>N/A</small>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function confirmAction(e, action){
    e.preventDefault();
    const url = e.currentTarget.href;

    let textMsg = '';
    if(action === 'accept') textMsg = "This will accept the order.";
    if(action === 'cancel') textMsg = "This will cancel the order.";
    if(action === 'complete') textMsg = "This will mark the order as completed.";

    Swal.fire({
        title: 'Are you sure?',
        text: textMsg,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#aaa',
        confirmButtonText: 'Yes'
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
