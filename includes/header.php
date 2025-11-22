<?php
// Get base path for navigation and assets
$basePath = getBasePath();
$baseUrl = getBaseUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Online Computer Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/style.css">
</head>
<body data-base-url="<?php echo $baseUrl; ?>">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $baseUrl; ?>index.php">
                <span style="font-size: 1.75rem; margin-right: 0.5rem;">🖥️</span>
                <span style="font-weight: 800;">TechStore</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $baseUrl; ?>index.php">
                            <i class="bi bi-house-door" style="margin-right: 0.25rem;"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $baseUrl; ?>products.php">
                            <i class="bi bi-grid" style="margin-right: 0.25rem;"></i>Products
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrl; ?>cart.php">
                                <i class="bi bi-cart" style="margin-right: 0.25rem;"></i>Cart 
                                <span class="badge bg-primary" id="cart-count" style="margin-left: 0.5rem; animation: pulse 2s infinite;">
                                    <?php
                                    if (isLoggedIn()) {
                                        $conn = getDBConnection();
                                        $stmt = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                                        $stmt->bind_param("i", $_SESSION['user_id']);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        $count = $result->fetch_array()[0];
                                        echo $count > 0 ? $count : '';
                                        $stmt->close();
                                        $conn->close();
                                    }
                                    ?>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrl; ?>orders.php">
                                <i class="bi bi-bag-check" style="margin-right: 0.25rem;"></i>My Orders
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrl; ?>admin/index.php">
                                <i class="bi bi-shield-check" style="margin-right: 0.25rem;"></i>Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <span class="navbar-text me-3" style="display: flex; align-items: center;">
                                <i class="bi bi-person-circle" style="margin-right: 0.5rem; font-size: 1.25rem;"></i>
                                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrl; ?>logout.php">
                                <i class="bi bi-box-arrow-right" style="margin-right: 0.25rem;"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrl; ?>login.php">
                                <i class="bi bi-box-arrow-in-right" style="margin-right: 0.25rem;"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary" href="<?php echo $baseUrl; ?>register.php" style="margin-left: 0.5rem; padding: 0.5rem 1.25rem !important;">
                                <i class="bi bi-person-plus" style="margin-right: 0.25rem;"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-4">

