<?php
require_once 'config.php';

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'products.php');
    exit();
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    $conn->close();
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'products.php');
    exit();
}

$product = $result->fetch_assoc();
$pageTitle = $product['name'];
$stmt->close();
$conn->close();
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <img src="<?php echo htmlspecialchars(getImageUrl($product['image_url'])); ?>" 
             class="img-fluid product-detail-image" 
             alt="<?php echo htmlspecialchars($product['name']); ?>"
             onerror="this.src='https://via.placeholder.com/500x500?text=No+Image'">
    </div>
    
    <div class="col-md-6">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="text-muted">
            <span class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span>
        </p>
        
        <div class="mb-3">
            <h2 class="text-primary">$<?php echo number_format($product['price'], 2); ?></h2>
        </div>
        
        <div class="mb-3">
            <?php if ($product['stock'] > 0): ?>
                <span class="badge bg-success fs-6">In Stock (<?php echo $product['stock']; ?> available)</span>
            <?php else: ?>
                <span class="badge bg-danger fs-6">Out of Stock</span>
            <?php endif; ?>
        </div>
        
        <div class="mb-4">
            <h4>Description</h4>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
        
        <?php if (!empty($product['specifications'])): ?>
        <div class="mb-4">
            <button class="btn btn-outline-primary w-100 mb-3 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="collapse" data-bs-target="#specificationsCollapse" aria-expanded="false" aria-controls="specificationsCollapse">
                <i class="bi bi-chevron-down me-2 specifications-icon"></i> 
                <span>View Specifications</span>
            </button>
            <div class="collapse" id="specificationsCollapse">
                <div class="card card-body specifications-card">
                    <h5 class="mb-3"><i class="bi bi-list-check me-2"></i>Specifications</h5>
                    <div class="specifications-content">
                        <?php 
                        $specs = explode("\n", $product['specifications']);
                        echo '<ul class="list-unstyled specifications-list">';
                        foreach ($specs as $spec) {
                            $spec = trim($spec);
                            if (!empty($spec)) {
                                // Check if it's a key-value pair (contains colon)
                                if (strpos($spec, ':') !== false) {
                                    list($key, $value) = explode(':', $spec, 2);
                                    echo '<li class="mb-3 pb-2 border-bottom"><strong class="text-primary">' . htmlspecialchars(trim($key)) . ':</strong> <span class="text-muted ms-2">' . htmlspecialchars(trim($value)) . '</span></li>';
                                } else {
                                    echo '<li class="mb-2">' . htmlspecialchars($spec) . '</li>';
                                }
                            }
                        }
                        echo '</ul>';
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (isLoggedIn()): ?>
            <?php if ($product['stock'] > 0): ?>
                <form id="add-to-cart-form" class="mb-3">
                    <div class="row g-3 align-items-end">
                        <div class="col-auto">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-primary btn-lg" 
                                    onclick="addToCart(<?php echo $product['id']; ?>, document.getElementById('quantity').value)">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <a href="login.php" class="btn btn-primary">Login to Add to Cart</a>
            </div>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="products.php" class="btn btn-outline-secondary">← Back to Products</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

