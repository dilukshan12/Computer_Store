<?php
require_once 'config.php';
requireLogin();

$pageTitle = 'My Orders';
include 'includes/header.php';

$conn = getDBConnection();
$user_id = getUserId();

// Get user orders
$stmt = $conn->prepare("
    SELECT o.id, o.total_price, o.order_date, o.status,
           COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.order_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
$conn->close();
?>

<h2 class="mb-4">My Orders</h2>

<?php if ($orders->num_rows > 0): ?>
    <div class="row">
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="col-md-12 mb-3">
                <div class="card order-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <h5>Order #<?php echo $order['id']; ?></h5>
                                <p class="text-muted mb-0">
                                    <small><?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></small>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-0">
                                    <strong>Items:</strong> <?php echo $order['item_count']; ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-0">
                                    <strong>Total:</strong> 
                                    <span class="text-primary">$<?php echo number_format($order['total_price'], 2); ?></span>
                                </p>
                            </div>
                            <div class="col-md-3 text-end">
                                <span class="badge bg-<?php 
                                    echo $order['status'] == 'pending' ? 'warning' : 
                                        ($order['status'] == 'completed' ? 'success' : 'secondary'); 
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                                <br>
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary mt-2">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">📦</div>
        <h3>No orders yet</h3>
        <p>Start shopping to see your orders here!</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

