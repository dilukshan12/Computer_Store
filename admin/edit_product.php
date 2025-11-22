<?php
require_once '../config.php';
requireAdmin();

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/products.php');
    exit();
}

$conn = getDBConnection();
$error = '';
$success = '';

// Function to handle file upload
function handleImageUpload($file, $product_id = null) {
    $uploadDir = '../uploads/';
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = $file['type'];
    
    if (!in_array($fileType, $allowedTypes)) {
        return false; // Invalid file type
    }
    
    // Validate file size (max 5MB)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return false; // File too large
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'product_' . ($product_id ? $product_id . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return 'uploads/' . $filename; // Return relative path
    }
    
    return false; // Upload failed
}

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    $conn->close();
    $baseUrl = getBaseUrl();
    header('Location: ' . $baseUrl . 'admin/products.php');
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specifications = trim($_POST['specifications'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    
    // Validation
    if (empty($name) || empty($description) || $price <= 0 || empty($category)) {
        $error = 'Please fill all required fields.';
    } else {
        // Handle image upload
        $final_image_url = $product['image_url']; // Keep existing image by default
        
        // Priority: uploaded file > URL input > existing image
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['image_file'], $product_id);
            if ($uploadResult === false) {
                $error = 'Invalid image file. Please upload a valid image (JPEG, PNG, GIF, or WebP) under 5MB.';
            } elseif ($uploadResult !== null) {
                $final_image_url = $uploadResult;
                // Delete old image if it's a local file
                if (!empty($product['image_url']) && strpos($product['image_url'], 'uploads/') === 0 && file_exists('../' . $product['image_url'])) {
                    @unlink('../' . $product['image_url']);
                }
            }
        } elseif (!empty($image_url)) {
            $final_image_url = $image_url;
            // Delete old image if it's a local file
            if (!empty($product['image_url']) && strpos($product['image_url'], 'uploads/') === 0 && file_exists('../' . $product['image_url'])) {
                @unlink('../' . $product['image_url']);
            }
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, specifications = ?, price = ?, image_url = ?, category = ?, stock = ? WHERE id = ?");
            $stmt->bind_param("sssdssii", $name, $description, $specifications, $price, $final_image_url, $category, $stock, $product_id);
            
            if ($stmt->execute()) {
                $success = 'Product updated successfully!';
                // Refresh product data
                $product['name'] = $name;
                $product['description'] = $description;
                $product['specifications'] = $specifications;
                $product['price'] = $price;
                $product['image_url'] = $final_image_url;
                $product['category'] = $category;
                $product['stock'] = $stock;
            } else {
                $error = 'Failed to update product. Please try again.';
            }
            
            $stmt->close();
        }
    }
}

$conn->close();

$pageTitle = 'Edit Product';
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Product</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="edit_product.php?id=<?php echo $product_id; ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="specifications" class="form-label">Specifications</label>
                        <textarea class="form-control" id="specifications" name="specifications" rows="6" placeholder="Enter specifications, one per line. Use format: Key: Value or just text"><?php echo htmlspecialchars($product['specifications'] ?? ''); ?></textarea>
                        <small class="text-muted">Enter one specification per line. Use format: "Key: Value" (e.g., "Processor: Intel Core i7") or plain text.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price *</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo $product['price']; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?php echo $product['stock']; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Laptops" <?php echo $product['category'] == 'Laptops' ? 'selected' : ''; ?>>Laptops</option>
                            <option value="Desktops" <?php echo $product['category'] == 'Desktops' ? 'selected' : ''; ?>>Desktops</option>
                            <option value="Graphic Cards" <?php echo $product['category'] == 'Graphic Cards' ? 'selected' : ''; ?>>Graphic Cards</option>
                            <option value="Memories" <?php echo $product['category'] == 'Memories' ? 'selected' : ''; ?>>Memories</option>
                            <option value="Accessories" <?php echo $product['category'] == 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div class="card" style="max-width: 300px;">
                            <div class="card-body p-2">
                                <img src="<?php echo htmlspecialchars(getImageUrl($product['image_url'])); ?>" 
                                     id="current-image"
                                     class="img-fluid rounded"
                                     style="width: 100%; height: 250px; object-fit: cover;"
                                     alt="Current product image"
                                     onerror="this.src='https://via.placeholder.com/300x250?text=No+Image'">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_file" class="form-label">Upload New Image</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" 
                               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <small class="text-muted">Upload an image file (JPEG, PNG, GIF, or WebP, max 5MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_url" class="form-label">Or Image URL</label>
                        <input type="url" class="form-control" id="image_url" name="image_url"
                               value="<?php echo htmlspecialchars($product['image_url']); ?>"
                               placeholder="https://example.com/image.jpg">
                        <small class="text-muted">Alternatively, provide an image URL. File upload takes priority.</small>
                    </div>
                    
                    <div class="mb-3">
                        <div id="image-preview" style="display: none;">
                            <label class="form-label">New Image Preview</label>
                            <div class="card" style="max-width: 300px;">
                                <div class="card-body p-2">
                                    <img id="preview-img" src="" alt="Preview" class="img-fluid rounded" style="width: 100%; height: 250px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Update Product</button>
                        <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const imageFileInput = document.getElementById('image_file');
    const imageUrlInput = document.getElementById('image_url');
    const previewDiv = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const currentImage = document.getElementById('current-image');
    
    // Handle file input change
    if (imageFileInput) {
        imageFileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPEG, PNG, GIF, or WebP)');
                    e.target.value = '';
                    previewDiv.style.display = 'none';
                    return;
                }
                
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Image file size must be less than 5MB');
                    e.target.value = '';
                    previewDiv.style.display = 'none';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewDiv.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                previewDiv.style.display = 'none';
            }
        });
    }
    
    // Handle URL input change
    if (imageUrlInput) {
        imageUrlInput.addEventListener('input', function(e) {
            const url = e.target.value.trim();
            if (url && url.startsWith('http')) {
                previewImg.src = url;
                previewImg.onload = function() {
                    previewDiv.style.display = 'block';
                };
                previewImg.onerror = function() {
                    previewDiv.style.display = 'none';
                };
            } else {
                previewDiv.style.display = 'none';
            }
        });
    }
});
</script>

<?php include '../includes/footer.php'; ?>

