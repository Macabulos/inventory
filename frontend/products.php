<?php
require_once '../connection/auth.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
    <style>
        /* Reuse styles from dashboard.php */
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f8f9fa;
            --sidebar-width: 250px;
            --header-height: 60px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles (same as dashboard) */
        .sidebar {
            width: var(--sidebar-width);
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 20px;
            background-color: #1a252f;
            text-align: center;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu ul {
            list-style: none;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 12px 20px;
            color: #b8c7ce;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover, 
        .sidebar-menu li a.active {
            color: white;
            background-color: #1e282c;
            border-left: 3px solid var(--primary-color);
        }
        
        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .header-left h1 {
            font-size: 24px;
            margin-bottom: 0;
        }
        
        .header-right {
            display: flex;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .logout-btn {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            margin-left: 15px;
        }
        
        /* Content Box */
        .content-box {
            background-color: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        /* Table */
        .dataTables_wrapper {
            margin-top: 20px;
        }
        
        .dataTables_filter input {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        /* Buttons */
        .btn {
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #357abd;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 5px;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 600;
        }
        
        .close {
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #777;
        }
        
        .close:hover {
            color: #333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 80px;
        }
        
        .modal-footer {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 10px;
        }
        
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar (same as dashboard) -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Inventory System</h3>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="products.php" class="active"><i class="fas fa-boxes"></i> Products</a></li>
                    <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                    <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <?php endif; ?>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-left">
                    <h1>Products</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['name']); ?>&background=4a90e2&color=fff" alt="User">
                        <div>
                            <div><?php echo htmlspecialchars($_SESSION['name']); ?></div>
                            <small><?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?></small>
                        </div>
                    </div>
                    <button class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i></button>
                </div>
            </div>
            
            <div class="content-box">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0;">All Products</h3>
                    <button class="btn btn-primary" onclick="openAddProductModal()">
                        <i class="fas fa-plus"></i> Add Product
                    </button>
                </div>
                
                <table id="productsTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Product</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="form-group">
                    <label for="productName">Product Name</label>
                    <input type="text" id="productName" required>
                </div>
                <div class="form-group">
                    <label for="productCategory">Category</label>
                    <select id="productCategory" required>
                        <option value="">Select Category</option>
                        <!-- Categories will be loaded via AJAX -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="productPrice">Price</label>
                    <input type="number" id="productPrice" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="productQuantity">Quantity</label>
                    <input type="number" id="productQuantity" min="0" required>
                </div>
                <div class="form-group">
                    <label for="productBarcode">Barcode (optional)</label>
                    <input type="text" id="productBarcode">
                </div>
                <div class="form-group">
                    <label for="productDescription">Description</label>
                    <textarea id="productDescription"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Stock Adjustment Modal -->
    <div id="stockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Adjust Stock</h3>
                <span class="close" onclick="closeStockModal()">&times;</span>
            </div>
            <form id="stockForm">
                <input type="hidden" id="stockProductId">
                <div class="form-group">
                    <label for="currentStock">Current Stock</label>
                    <input type="number" id="currentStock" disabled>
                </div>
                <div class="form-group">
                    <label for="adjustmentType">Action</label>
                    <select id="adjustmentType" required>
                        <option value="add">Add Stock</option>
                        <option value="remove">Remove Stock</option>
                        <option value="set">Set Stock</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adjustmentQuantity">Quantity</label>
                    <input type="number" id="adjustmentQuantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="adjustmentNotes">Notes</label>
                    <textarea id="adjustmentNotes" placeholder="Reason for adjustment..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeStockModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script>
        let productsTable;
        
        $(document).ready(function() {
            // Initialize DataTable
            productsTable = $('#productsTable').DataTable({
                ajax: {
                    url: 'api/products.php',
                    dataSrc: ''
                },
                columns: [
                    { data: 'id' },
                    { data: 'name' },
                    { 
                        data: 'category_name',
                        render: function(data, type, row) {
                            return data || 'Uncategorized';
                        }
                    },
                    { 
                        data: 'price',
                        render: function(data) {
                            return '$' + parseFloat(data).toFixed(2);
                        }
                    },
                    { data: 'quantity' },
                    { 
                        data: 'quantity',
                        render: function(data) {
                            if (data > 20) {
                                return '<span class="badge badge-success">In Stock</span>';
                            } else if (data > 5) {
                                return '<span class="badge badge-warning">Low Stock</span>';
                            } else {
                                return '<span class="badge badge-danger">Critical</span>';
                            }
                        }
                    },
                    {
                        data: 'id',
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-primary btn-sm" onclick="editProduct(${data})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success btn-sm" onclick="adjustStock(${data}, ${row.quantity})">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteProduct(${data})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        },
                        orderable: false
                    }
                ],
                responsive: true
            });
            
            // Load categories for dropdown
            loadCategories();
            
            // Form submission
            $('#productForm').submit(function(e) {
                e.preventDefault();
                saveProduct();
            });
            
            $('#stockForm').submit(function(e) {
                e.preventDefault();
                updateStock();
            });
        });
        
        function loadCategories() {
            $.ajax({
                url: '../backend/categories.php',
                method: 'GET',
                success: function(data) {
                    const dropdown = $('#productCategory');
                    dropdown.empty();
                    dropdown.append('<option value="">Select Category</option>');
                    
                    data.forEach(category => {
                        dropdown.append(`<option value="${category.id}">${category.name}</option>`);
                    });
                }
            });
        }
        
        function openAddProductModal() {
            $('#modalTitle').text('Add New Product');
            $('#productForm')[0].reset();
            $('#productId').val('');
            $('#productModal').show();
        }
        
        function editProduct(id) {
            $.ajax({
                url: `../backend/products.php?id=${id}`,
                method: 'GET',
                success: function(product) {
                    $('#modalTitle').text('Edit Product');
                    $('#productId').val(product.id);
                    $('#productName').val(product.name);
                    $('#productCategory').val(product.category_id || '');
                    $('#productPrice').val(product.price);
                    $('#productQuantity').val(product.quantity);
                    $('#productBarcode').val(product.barcode || '');
                    $('#productDescription').val(product.description || '');
                    $('#productModal').show();
                }
            });
        }
        
        function saveProduct() {
            const productData = {
                id: $('#productId').val(),
                name: $('#productName').val(),
                category_id: $('#productCategory').val(),
                price: $('#productPrice').val(),
                quantity: $('#productQuantity').val(),
                barcode: $('#productBarcode').val(),
                description: $('#productDescription').val()
            };
            
            const method = productData.id ? 'PUT' : 'POST';
            const url = 'api/products.php' + (productData.id ? `?id=${productData.id}` : '');
            
            $.ajax({
                url: url,
                method: method,
                data: JSON.stringify(productData),
                contentType: 'application/json',
                success: function() {
                    closeModal();
                    productsTable.ajax.reload();
                    showAlert('Product saved successfully!', 'success');
                },
                error: function(xhr) {
                    showAlert(xhr.responseJSON?.error || 'Error saving product', 'error');
                }
            });
        }
        
        function adjustStock(id, currentQuantity) {
            $('#stockProductId').val(id);
            $('#currentStock').val(currentQuantity);
            $('#adjustmentQuantity').val('');
            $('#adjustmentNotes').val('');
            $('#stockModal').show();
        }
        
        function updateStock() {
            const stockData = {
                product_id: $('#stockProductId').val(),
                action: $('#adjustmentType').val(),
                quantity: $('#adjustmentQuantity').val(),
                notes: $('#adjustmentNotes').val()
            };
            
            $.ajax({
                url: 'api/stock.php',
                method: 'POST',
                data: JSON.stringify(stockData),
                contentType: 'application/json',
                success: function() {
                    closeStockModal();
                    productsTable.ajax.reload();
                    showAlert('Stock updated successfully!', 'success');
                },
                error: function(xhr) {
                    showAlert(xhr.responseJSON?.error || 'Error updating stock', 'error');
                }
            });
        }
        
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                $.ajax({
                    url: `api/products.php?id=${id}`,
                    method: 'DELETE',
                    success: function() {
                        productsTable.ajax.reload();
                        showAlert('Product deleted successfully!', 'success');
                    },
                    error: function(xhr) {
                        showAlert(xhr.responseJSON?.error || 'Error deleting product', 'error');
                    }
                });
            }
        }
        
        function closeModal() {
            $('#productModal').hide();
        }
        
        function closeStockModal() {
            $('#stockModal').hide();
        }
        
        function showAlert(message, type) {
            // Implement a nice alert/notification system
            alert(message); // Simple alert for now
        }
        
        function logout() {
            fetch('api/logout.php')
                .then(() => {
                    window.location.href = 'login.php';
                });
        }
    </script>
</body>
</html>