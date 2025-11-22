<?php
require_once '../config.php';
requireAdmin();

$pageTitle = 'Manage Products';
include '../includes/header.php';

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    
    // Get product image URL before deleting
    $stmt = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    
    // Delete the product
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();
    
    // Delete associated image file if it's a local file
    if (!empty($product['image_url']) && strpos($product['image_url'], 'uploads/') === 0) {
        $imagePath = '../' . $product['image_url'];
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }
    }
    
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/products.php');
    exit();
}

// Get all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Products</h2>
    <a href="add_product.php" class="btn btn-primary">Add New Product</a>
</div>

<?php if (count($products) > 0): ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars(getImageUrl($product['image_url'])); ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'">
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="products.php?delete=<?php echo $product['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <p>No products found. <a href="add_product.php">Add your first product</a></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

