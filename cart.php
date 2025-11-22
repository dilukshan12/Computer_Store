<?php
require_once 'config.php';
requireLogin();

$pageTitle = 'Shopping Cart';
include 'includes/header.php';

$conn = getDBConnection();
$user_id = getUserId();

// Get cart items with product details
$stmt = $conn->prepare("
    SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.image_url, p.stock, p.category
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

// Calculate total
$total = 0;
$items_data = [];
while ($item = $cart_items->fetch_assoc()) {
    $item_total = $item['price'] * $item['quantity'];
    $total += $item_total;
    $items_data[] = $item;
}

$stmt->close();
$conn->close();
?>

<h2 class="mb-4">Shopping Cart</h2>

<?php if (count($items_data) > 0): ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <?php foreach ($items_data as $item): ?>
                        <div class="cart-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="<?php echo htmlspecialchars(getImageUrl($item['image_url'])); ?>" 
                                         class="img-fluid rounded" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/100x100?text=No+Image'">
                                </div>
                                <div class="col-md-4">
                                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <p class="text-muted mb-0">
                                        <small><?php echo htmlspecialchars($item['category']); ?></small>
                                    </p>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" 
                                           class="form-control quantity-input" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" 
                                           max="<?php echo $item['stock']; ?>"
                                           onchange="updateCartQuantity(<?php echo $item['cart_id']; ?>, this.value)">
                                    <small class="text-muted">Max: <?php echo $item['stock']; ?></small>
                                </div>
                                <div class="col-md-2 text-center">
                                    <strong>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                                    <br>
                                    <small class="text-muted">$<?php echo number_format($item['price'], 2); ?> each</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button class="btn btn-danger btn-sm" 
                                            onclick="removeFromCart(<?php echo $item['cart_id']; ?>)">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tax (10%):</span>
                        <strong>$<?php echo number_format($total * 0.10, 2); ?></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span><strong>Total:</strong></span>
                        <strong class="text-primary">$<?php echo number_format($total * 1.10, 2); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-primary w-100 btn-lg">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">🛒</div>
        <h3>Your cart is empty</h3>
        <p>Start adding products to your cart!</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

