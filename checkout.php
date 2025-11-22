<?php
require_once 'config.php';
requireLogin();

$error = '';
$success = '';

$conn = getDBConnection();
$user_id = getUserId();

// Get cart items
$stmt = $conn->prepare("
    SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

$items = [];
$total = 0;
while ($item = $cart_items->fetch_assoc()) {
    // Check stock availability
    if ($item['quantity'] > $item['stock']) {
        $error = "Insufficient stock for {$item['name']}. Only {$item['stock']} available.";
        break;
    }
    $item_total = $item['price'] * $item['quantity'];
    $total += $item_total;
    $items[] = $item;
}

$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error) && count($items) > 0) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create order
        $total_with_tax = $total * 1.10;
        $status = 'pending';
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $user_id, $total_with_tax, $status);
        $stmt->execute();
        $order_id = $conn->insert_id;
        $stmt->close();
        
        // Create order items and update stock
        foreach ($items as $item) {
            // Insert order item
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
            $stmt->close();
            
            // Update product stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $item['quantity'], $item['id']);
            $stmt->execute();
            $stmt->close();
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // Commit transaction
        $conn->commit();
        
        $success = "Order placed successfully! Order ID: #{$order_id}";
        $baseUrl = getBaseUrl();
        header("Refresh: 2; url=" . $baseUrl . "orders.php");
        
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Order failed. Please try again.";
    }
}

$conn->close();

$pageTitle = 'Checkout';
include 'includes/header.php';
?>

<h2 class="mb-4">Checkout</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if (count($items) > 0 && empty($error)): ?>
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
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (10%):</span>
                        <strong>$<?php echo number_format($total * 0.10, 2); ?></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span><strong>Total:</strong></span>
                        <strong class="text-primary fs-4">$<?php echo number_format($total * 1.10, 2); ?></strong>
                    </div>
                    
                    <form method="POST" action="checkout.php">
                        <button type="submit" class="btn btn-primary w-100 btn-lg">Place Order</button>
                    </form>
                    
                    <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">Back to Cart</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        <h4>No items in cart</h4>
        <p>Add some products to your cart before checkout.</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

