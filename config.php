<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'computer_store');

// Host link configuration (base URL for absolute links)
// Set to empty string '' to auto-detect from current request
// Or set to full URL like 'http://localhost' or 'https://yourdomain.com'
define('HOST_LINK', 'http://localhost'); // Set to your domain or localhost

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
function getDBConnection() {
    try {
        // Use port if specified, otherwise use default
        $port = defined('DB_PORT') ? (int)DB_PORT : 3306;
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, $port);
        
        if ($conn->connect_error) {
            $errorMsg = "Connection failed: " . $conn->connect_error;
            
            // Provide helpful error messages
            if (strpos($conn->connect_error, 'refused') !== false || strpos($conn->connect_error, 'No connection could be made') !== false) {
                $errorMsg .= "\n\nMySQL server is not running. Please start MySQL from XAMPP Control Panel.";
            } elseif (strpos($conn->connect_error, 'Unknown database') !== false) {
                $errorMsg .= "\n\nDatabase '" . DB_NAME . "' does not exist. Please:\n";
                $errorMsg .= "1. Import database.sql in phpMyAdmin\n";
                $errorMsg .= "2. Or create the database manually";
            } elseif (strpos($conn->connect_error, 'Access denied') !== false) {
                $errorMsg .= "\n\nInvalid database credentials. Please check config.php";
            }
            
            die($errorMsg);
        }
        return $conn;
    } catch (Exception $e) {
        $errorMsg = "Database connection error: " . $e->getMessage();
        
        if (strpos($e->getMessage(), 'refused') !== false || strpos($e->getMessage(), 'No connection could be made') !== false) {
            $errorMsg .= "\n\nMySQL server is not running. Please start MySQL from XAMPP Control Panel.";
        }
        
        die($errorMsg);
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        $baseUrl = getBaseUrl();
        header('Location: ' . $baseUrl . 'login.php');
        exit();
    }
}

// Require admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $baseUrl = getBaseUrl();
        header('Location: ' . $baseUrl . 'index.php');
        exit();
    }
}

// Get current user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get base path for assets and links
function getBasePath() {
    // Get the directory of the current script
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptDir = dirname($scriptPath);
    $scriptDir = str_replace('\\', '/', $scriptDir);
    
    // Normalize: ensure it starts with /
    if ($scriptDir === '.' || $scriptDir === '') {
        $scriptDir = '/';
    } else {
        $scriptDir = '/' . trim($scriptDir, '/');
    }
    
    // If we're in admin directory, go up one level to get base
    if (strpos($scriptDir, '/admin') !== false) {
        // Get parent directory
        $basePath = dirname($scriptDir);
        // Normalize
        if ($basePath === '/' || $basePath === '.' || $basePath === '') {
            return '/';
        }
        return rtrim($basePath, '/') . '/';
    }
    
    // Return the script directory path
    return rtrim($scriptDir, '/') . '/';
}

// Get base URL path (for assets, API calls, etc.)
function getBaseUrl() {
    return getBasePath();
}

// Get full host URL (scheme + host + base path)
// Useful for generating absolute URLs (emails, API responses, etc.)
function getHostLink() {
    // If HOST_LINK is explicitly set, use it
    $hostLink = defined('HOST_LINK') ? HOST_LINK : '';
    if (!empty($hostLink)) {
        return rtrim($hostLink, '/') . getBasePath();
    }
    
    // Auto-detect from current request
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = getBasePath();
    
    return $protocol . $host . $basePath;
}

// Get image URL - handles both relative paths and absolute URLs
function getImageUrl($imageUrl) {
    if (empty($imageUrl)) {
        return 'https://via.placeholder.com/300x300?text=No+Image';
    }
    
    // If it's already a full URL, return as is
    if (strpos($imageUrl, 'http://') === 0 || strpos($imageUrl, 'https://') === 0) {
        return $imageUrl;
    }
    
    // If it's a relative path (starts with uploads/ or assets/), convert to absolute path from document root
    if (strpos($imageUrl, 'uploads/') === 0 || strpos($imageUrl, 'assets/') === 0) {
        // Use config.php location to determine project root (config.php is always at project root)
        $configFile = __FILE__;
        $configFile = str_replace('\\', '/', $configFile); // Normalize Windows paths
        
        // Get document root and normalize
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $docRoot = str_replace('\\', '/', $docRoot);
        $docRoot = rtrim($docRoot, '/');
        
        // Get project root directory
        $projectRootDir = dirname($configFile);
        $projectRootDir = str_replace('\\', '/', $projectRootDir);
        $projectRootDir = rtrim($projectRootDir, '/');
        
        // Verify the image file exists
        $imageFilePath = $projectRootDir . '/' . $imageUrl;
        if (!file_exists($imageFilePath)) {
            // File doesn't exist, return placeholder
            return 'https://via.placeholder.com/300x300?text=No+Image';
        }
        
        // Calculate path from document root to project root more robustly
        $projectPath = '';
        if (strpos($projectRootDir, $docRoot) === 0) {
            // Project is inside document root
            $projectPath = substr($projectRootDir, strlen($docRoot));
            $projectPath = str_replace('\\', '/', $projectPath);
            $projectPath = trim($projectPath, '/');
        } else {
            // Project is outside document root - use a fallback approach
            // Try to get the path relative to document root using realpath
            $docRootReal = realpath($docRoot);
            $projectRootReal = realpath($projectRootDir);
            if ($docRootReal && $projectRootReal && strpos($projectRootReal, $docRootReal) === 0) {
                $projectPath = substr($projectRootReal, strlen($docRootReal));
                $projectPath = str_replace('\\', '/', $projectPath);
                $projectPath = trim($projectPath, '/');
            } else {
                // If we can't determine the path, try using REQUEST_URI to get the base path
                $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
                $scriptName = str_replace('\\', '/', $scriptName);
                $scriptDir = dirname($scriptName);
                if ($scriptDir !== '/' && $scriptDir !== '.') {
                    $projectPath = trim($scriptDir, '/');
                }
            }
        }
        
        // Build absolute URL path and encode spaces and special characters
        $imagePath = $imageUrl;
        // URL-encode each path segment to handle spaces and special characters
        $pathParts = explode('/', $imagePath);
        $encodedParts = array_map('rawurlencode', $pathParts);
        $encodedImagePath = implode('/', $encodedParts);
        
        if (empty($projectPath)) {
            // Project is at document root
            return '/' . $encodedImagePath;
        } else {
            // Project is in a subdirectory - encode project path segments too
            $projectParts = explode('/', $projectPath);
            $encodedProjectParts = array_map('rawurlencode', $projectParts);
            $encodedProjectPath = implode('/', $encodedProjectParts);
            return '/' . $encodedProjectPath . '/' . $encodedImagePath;
        }
    }
    
    // Return as is for other cases
    return $imageUrl;
}
?>

