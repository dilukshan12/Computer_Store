<?php
require_once '../config.php';
requireAdmin();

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
        $conn = getDBConnection();
        
        // Handle image upload
        $final_image_url = '';
        
        // Priority: uploaded file > URL input > placeholder
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['image_file']);
            if ($uploadResult === false) {
                $error = 'Invalid image file. Please upload a valid image (JPEG, PNG, GIF, or WebP) under 5MB.';
            } elseif ($uploadResult !== null) {
                $final_image_url = $uploadResult;
            }
        } elseif (!empty($image_url)) {
            $final_image_url = $image_url;
        } else {
            // Use placeholder if no image provided
            $final_image_url = 'https://via.placeholder.com/300x300?text=No+Image';
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, specifications, price, image_url, category, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdssi", $name, $description, $specifications, $price, $final_image_url, $category, $stock);
            
            if ($stmt->execute()) {
                $success = 'Product added successfully!';
                $baseUrl = getBaseUrl();
                header("Refresh: 2; url=" . $baseUrl . "admin/products.php");
            } else {
                $error = 'Failed to add product. Please try again.';
            }
            
            $stmt->close();
        }
        
        $conn->close();
    }
}

$pageTitle = 'Add Product';
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Add New Product</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="add_product.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="specifications" class="form-label">Specifications</label>
                        <textarea class="form-control" id="specifications" name="specifications" rows="6" placeholder="Enter specifications, one per line. Use format: Key: Value or just text"><?php echo htmlspecialchars($_POST['specifications'] ?? ''); ?></textarea>
                        <small class="text-muted">Enter one specification per line. Use format: "Key: Value" (e.g., "Processor: Intel Core i7") or plain text.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price *</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Laptops" <?php echo (($_POST['category'] ?? '') == 'Laptops') ? 'selected' : ''; ?>>Laptops</option>
                            <option value="Desktops" <?php echo (($_POST['category'] ?? '') == 'Desktops') ? 'selected' : ''; ?>>Desktops</option>
                            <option value="Graphic Cards" <?php echo (($_POST['category'] ?? '') == 'Graphic Cards') ? 'selected' : ''; ?>>Graphic Cards</option>
                            <option value="Memories" <?php echo (($_POST['category'] ?? '') == 'Memories') ? 'selected' : ''; ?>>Memories</option>
                            <option value="Accessories" <?php echo (($_POST['category'] ?? '') == 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_file" class="form-label">Product Image</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" 
                               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <small class="text-muted">Upload an image file (JPEG, PNG, GIF, or WebP, max 5MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_url" class="form-label">Or Image URL</label>
                        <input type="url" class="form-control" id="image_url" name="image_url"
                               value="<?php echo htmlspecialchars($_POST['image_url'] ?? ''); ?>"
                               placeholder="https://example.com/image.jpg">
                        <small class="text-muted">Alternatively, provide an image URL. File upload takes priority.</small>
                    </div>
                    
                    <div class="mb-3">
                        <div id="image-preview" style="display: none;">
                            <label class="form-label">Image Preview</label>
                            <div class="card" style="max-width: 300px;">
                                <div class="card-body p-2">
                                    <img id="preview-img" src="" alt="Preview" class="img-fluid rounded" style="width: 100%; height: 250px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Add Product</button>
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

