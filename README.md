# Online Computer Store

**A web-based platform to browse, search, and purchase computer products.**

A full-stack web application built with HTML5, CSS, Bootstrap, JavaScript, PHP, and MySQL.

## Features

### User Features
- ✅ User registration and login/logout
- ✅ Browse computer products by category (Desktops, Laptops, Graphic Cards, Memories, Accessories)
- ✅ View product details
- ✅ Search and filter products
- ✅ Add products to shopping cart
- ✅ Remove items from cart
- ✅ Update cart quantities
- ✅ Checkout and place orders
- ✅ View order history and order details

### Admin Features
- ✅ Admin login
- ✅ Add/Edit/Delete products
- ✅ View all user orders
- ✅ Update order status
- ✅ View order details
- ✅ Admin dashboard with statistics

### Security Features
- ✅ Password hashing using `password_hash()`
- ✅ SQL injection protection using prepared statements
- ✅ Session management for authentication
- ✅ Input validation (client-side and server-side)
- ✅ XSS protection using `htmlspecialchars()`

### Design Features
- ✅ Responsive design using Bootstrap 5
- ✅ Modern and clean UI
- ✅ Mobile-friendly layout
- ✅ Custom CSS styling

## Technologies Used

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Server**: XAMPP / LAMP / WAMP

## Installation & Setup

### Prerequisites
- XAMPP (or LAMP/WAMP) installed
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

### Step 1: Clone/Download Project
1. Download or clone this project
2. Place it in your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\computer_store\`
   - **LAMP**: `/var/www/html/computer_store/`
   - **WAMP**: `C:\wamp64\www\computer_store\`

### Step 2: Database Setup
1. Start Apache and MySQL in XAMPP Control Panel
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the `database.sql` file:
   - Click on "Import" tab
   - Choose file: `database.sql`
   - Click "Go"
4. The database `computer_store` will be created with sample data

### Step 3: Configure Database Connection
1. Open `config.php`
2. Update database credentials if needed (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'computer_store');
   ```

### Step 4: Access the Application
1. Open your web browser
2. Navigate to: `http://localhost/computer_store/` (or your project path)
3. You should see the homepage

## Default Login Credentials

### Admin Account
- **Email**: `admin@store.com`
- **Password**: `admin123`

### User Account
- Register a new account using the registration page

## Project Structure

```
computer_store/
├── admin/                  # Admin panel pages
│   ├── index.php          # Admin dashboard
│   ├── products.php       # Manage products
│   ├── add_product.php    # Add new product
│   ├── edit_product.php   # Edit product
│   ├── orders.php         # View all orders
│   └── order_details.php  # Order details
├── api/                   # API endpoints for AJAX
│   ├── add_to_cart.php
│   ├── remove_from_cart.php
│   ├── update_cart.php
│   └── get_cart_count.php
├── assets/
│   ├── css/
│   │   └── style.css      # Custom styles
│   └── js/
│       └── main.js        # JavaScript functions
├── includes/
│   ├── header.php         # Common header
│   └── footer.php         # Common footer
├── config.php             # Database configuration
├── database.sql           # Database schema
├── index.php              # Homepage
├── products.php           # Browse products
├── product.php            # Product details
├── cart.php               # Shopping cart
├── checkout.php           # Checkout page
├── orders.php             # User orders
├── order_details.php      # Order details
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout
└── README.md              # This file
```

## Database Schema

### Tables
- **users**: User accounts (id, name, email, password, is_admin)
- **products**: Product catalog (id, name, description, price, image_url, category, stock)
- **cart**: Shopping cart items (id, user_id, product_id, quantity)
- **orders**: Order records (id, user_id, total_price, order_date, status)
- **order_items**: Individual items in orders (id, order_id, product_id, quantity, price)

## Usage Guide

### For Users
1. **Register/Login**: Create an account or login
2. **Browse Products**: View products on homepage or products page
3. **Search/Filter**: Use search bar or category filters
4. **View Details**: Click on any product to see details
5. **Add to Cart**: Click "Add to Cart" button (must be logged in)
6. **Manage Cart**: View cart, update quantities, or remove items
7. **Checkout**: Proceed to checkout and place order
8. **View Orders**: Check order history in "My Orders"

### For Admins
1. **Login**: Use admin credentials
2. **Dashboard**: View statistics and recent orders
3. **Manage Products**: Add, edit, or delete products
4. **Manage Orders**: View all orders and update status
5. **Order Details**: View detailed order information

## Features Implementation

### Security
- All passwords are hashed using PHP's `password_hash()` function
- All SQL queries use prepared statements to prevent SQL injection
- User input is sanitized using `htmlspecialchars()` to prevent XSS
- Session-based authentication
- Admin-only pages are protected

### Responsive Design
- Bootstrap 5 framework for responsive layout
- Mobile-friendly navigation
- Responsive product cards and forms
- Media queries for different screen sizes

### Data Validation
- Client-side validation using HTML5 and JavaScript
- Server-side validation using PHP
- Form validation with visual feedback

## Troubleshooting

### Database Connection Error
- Check if MySQL is running in XAMPP
- Verify database credentials in `config.php`
- Ensure database `computer_store` exists

### Session Issues
- Make sure `session_start()` is called before any output
- Check PHP session configuration

### Images Not Loading
- Product images use placeholder URLs
- Replace with actual image URLs in admin panel
- Or upload images to a local `images/` folder and update paths

## Future Enhancements (Optional)
- Product reviews and ratings
- Payment gateway integration
- Email notifications
- Advanced search with filters
- Wishlist functionality
- User profile management
- Product image upload
- Inventory management alerts

## License
This project is created for educational purposes as a web term project.

## Author
Created as a web development term project demonstrating full-stack web development skills.

---

**Note**: This is a demonstration project. For production use, additional security measures and optimizations would be required.

