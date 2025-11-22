<?php
require_once 'config.php';

$pageTitle = 'Products';
include 'includes/header.php';

$conn = getDBConnection();

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

$query .= " ORDER BY name ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get all categories for filter
$categories_stmt = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $categories_stmt->fetch_all(MYSQLI_ASSOC);
$categories_stmt->close();
$stmt->close();
$conn->close();
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Filter Products</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="products.php">
                    <div class="mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search products...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>"
                                        <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                    <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Clear Filters</a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>All Products</h2>
            <span class="text-muted">
                <?php echo $products->num_rows; ?> product(s) found
            </span>
        </div>
        
        <?php if ($products->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($product = $products->fetch_assoc()): ?>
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
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <h4>No products found</h4>
                <p>Try adjusting your search or filter criteria.</p>
                <a href="products.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

