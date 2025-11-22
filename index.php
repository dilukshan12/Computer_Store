<?php
require_once 'config.php';

$pageTitle = 'Home';
include 'includes/header.php';

// Get featured products (latest 6 products)
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$stmt->execute();
$featured_products = $stmt->get_result();
$stmt->close();
$conn->close();
?>

<div class="hero-section bg-primary text-white text-center py-5 mb-5 rounded position-relative">
    <div class="position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mb-4">Welcome to TechStore</h1>
        <p class="lead fs-4 mb-4" style="opacity: 0.95;">Your premium destination for cutting-edge computers, components, and accessories</p>
        <a href="products.php" class="btn btn-light btn-lg mt-3 px-5 py-3" style="font-weight: 700; letter-spacing: 1px;">
            <i class="bi bi-arrow-right-circle" style="margin-right: 0.5rem;"></i>Explore Collection
        </a>
    </div>
</div>

<h2 class="mb-4">Featured Products</h2>

<div class="row g-4">
    <?php if ($featured_products->num_rows > 0): ?>
        <?php while ($product = $featured_products->fetch_assoc()): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <span class="badge bg-secondary category-badge"><?php echo htmlspecialchars($product['category']); ?></span>
                    <img src="<?php echo htmlspecialchars(getImageUrl($product['image_url'])); ?>" 
                         class="card-img-top product-image" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                            <div>
                                <?php if ($product['stock'] > 0): ?>
                                    <span class="badge bg-success stock-badge">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger stock-badge">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">No products available at the moment.</div>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5">
    <div class="col-md-4 text-center mb-4">
        <div class="card h-100 category-feature-card" style="border: none; overflow: hidden;">
            <div class="card-body p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🖥️</div>
                <h3 class="fw-bold mb-3">Desktops</h3>
                <p class="mb-4" style="opacity: 0.9;">Powerful desktop computers for work and gaming</p>
                <a href="products.php?category=Desktops" class="btn btn-light" style="font-weight: 600;">
                    Browse Desktops <i class="bi bi-arrow-right" style="margin-left: 0.5rem;"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-center mb-4">
        <div class="card h-100 category-feature-card" style="border: none; overflow: hidden;">
            <div class="card-body p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💻</div>
                <h3 class="fw-bold mb-3">Laptops</h3>
                <p class="mb-4" style="opacity: 0.9;">Portable laptops for every need</p>
                <a href="products.php?category=Laptops" class="btn btn-light" style="font-weight: 600;">
                    Browse Laptops <i class="bi bi-arrow-right" style="margin-left: 0.5rem;"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-center mb-4">
        <div class="card h-100 category-feature-card" style="border: none; overflow: hidden;">
            <div class="card-body p-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎮</div>
                <h3 class="fw-bold mb-3">Components</h3>
                <p class="mb-4" style="opacity: 0.9;">Graphics cards, RAM, and more</p>
                <a href="products.php" class="btn btn-light" style="font-weight: 600;">
                    Browse Components <i class="bi bi-arrow-right" style="margin-left: 0.5rem;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

