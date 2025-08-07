<?php
require_once '../connection/auth.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - Dashboard</title>
    <style>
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
        
        /* Sidebar Styles */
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
        
        .sidebar-header h3 {
            margin-bottom: 0;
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
        
        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 16px;
            color: #666;
        }
        
        .card-icon {
            font-size: 24px;
            color: var(--primary-color);
        }
        
        .card-value {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .card-footer {
            font-size: 14px;
            color: #28a745;
        }
        
        /* Recent Activity */
        .recent-activity {
            background-color: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary-color);
        }
        
        .activity-details {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .activity-time {
            font-size: 12px;
            color: #777;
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Inventory System</h3>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="products.php"><i class="fas fa-boxes"></i> Products</a></li>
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
                    <h1>Dashboard</h1>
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
            
            <!-- Cards -->
            <div class="cards">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Total Products</div>
                        <div class="card-icon"><i class="fas fa-box"></i></div>
                    </div>
                    <div class="card-value" id="total-products">0</div>
                    <div class="card-footer"><i class="fas fa-sync-alt"></i> Updated just now</div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Total Categories</div>
                        <div class="card-icon"><i class="fas fa-tag"></i></div>
                    </div>
                    <div class="card-value" id="total-categories">0</div>
                    <div class="card-footer"><i class="fas fa-sync-alt"></i> Updated just now</div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Low Stock</div>
                        <div class="card-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                    <div class="card-value" id="low-stock">0</div>
                    <div class="card-footer"><i class="fas fa-sync-alt"></i> Updated just now</div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Total Value</div>
                        <div class="card-icon"><i class="fas fa-dollar-sign"></i></div>
                    </div>
                    <div class="card-value" id="total-value">$0</div>
                    <div class="card-footer"><i class="fas fa-sync-alt"></i> Updated just now</div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3 class="section-title">Recent Activity</h3>
                <ul class="activity-list" id="recent-activity">
                    <!-- Activity items will be loaded here -->
                </ul>
            </div>
        </div>
    </div>
    
    <script>
        // Load dashboard data
        function loadDashboardData() {
            fetch('../backend/dashboard.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('total-products').textContent = data.total_products;
                    document.getElementById('total-categories').textContent = data.total_categories;
                    document.getElementById('low-stock').textContent = data.low_stock;
                    document.getElementById('total-value').textContent = '$' + data.total_value.toLocaleString();
                    
                    // Update recent activity
                    const activityList = document.getElementById('recent-activity');
                    activityList.innerHTML = '';
                    
                    data.recent_activity.forEach(activity => {
                        const activityItem = document.createElement('li');
                        activityItem.className = 'activity-item';
                        
                        activityItem.innerHTML = `
                            <div class="activity-icon">
                                <i class="fas ${getActivityIcon(activity.action)}"></i>
                            </div>
                            <div class="activity-details">
                                <div class="activity-title">${activity.description}</div>
                                <div class="activity-time">${formatTime(activity.created_at)}</div>
                            </div>
                        `;
                        
                        activityList.appendChild(activityItem);
                    });
                })
                .catch(error => console.error('Error:', error));
        }
        
        function getActivityIcon(action) {
            switch(action) {
                case 'add': return 'fa-plus-circle';
                case 'remove': return 'fa-minus-circle';
                case 'update': return 'fa-edit';
                default: return 'fa-info-circle';
            }
        }
        
        function formatTime(timestamp) {
            const date = new Date(timestamp);
            return date.toLocaleString();
        }
        
        function logout() {
            fetch('api/logout.php')
                .then(() => {
                    window.location.href = 'login.php';
                });
        }
        
        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadDashboardData);
    </script>
</body>
</html>