<?php
require_once '../config.php';
requireAdmin();

$pageTitle = 'Manage Orders';
include '../includes/header.php';

$conn = getDBConnection();

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = trim($_POST['status'] ?? '');
    
    // Validate status value
    $valid_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    if (in_array($status, $valid_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        $stmt->close();
    }
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/orders.php');
    exit();
}

// Get all orders
$result = $conn->query("
    SELECT o.id, o.total_price, o.order_date, o.status,
           u.name as user_name, u.email as user_email,
           COUNT(oi.id) as item_count
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY o.order_date DESC
");
$orders = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<h2 class="mb-4">Manage Orders</h2>

<?php if (count($orders) > 0): ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <div>
                                    <strong><?php echo htmlspecialchars($order['user_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($order['user_email']); ?></small>
                                </div>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></td>
                            <td><?php echo $order['item_count']; ?> item(s)</td>
                            <td><strong>$<?php echo number_format($order['total_price'], 2); ?></strong></td>
                            <td>
                                <form method="POST" action="orders.php" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <p>No orders found.</p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

