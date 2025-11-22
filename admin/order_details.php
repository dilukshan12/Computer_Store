<?php
require_once '../config.php';
requireAdmin();

$order_id = $_GET['id'] ?? 0;

if (!$order_id) {
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/orders.php');
    exit();
}

$conn = getDBConnection();

// Get order details
$stmt = $conn->prepare("
    SELECT o.id, o.total_price, o.order_date, o.status,
           u.name as user_name, u.email as user_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    $conn->close();
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/orders.php');
    exit();
}

$order = $result->fetch_assoc();
$stmt->close();

// Get order items
$stmt = $conn->prepare("
    SELECT oi.quantity, oi.price, p.name, p.image_url, p.category
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_items = $stmt->get_result();
$stmt->close();
$conn->close();

$pageTitle = 'Order Details';
include '../includes/header.php';
?>

<h2 class="mb-4">Order Details #<?php echo $order['id']; ?></h2>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Items</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $order_items->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo htmlspecialchars(getImageUrl($item['image_url'])); ?>" 
                                             class="me-2" 
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($item['category']); ?></span></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Order Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?php 
                        echo $order['status'] == 'pending' ? 'warning' : 
                            ($order['status'] == 'completed' ? 'success' : 'secondary'); 
                    ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </p>
                <hr>
                <p class="mb-0"><strong>Total:</strong> 
                    <span class="text-primary fs-4">$<?php echo number_format($order['total_price'], 2); ?></span>
                </p>
                <a href="orders.php" class="btn btn-outline-secondary w-100 mt-3">Back to Orders</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

