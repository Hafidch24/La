<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css'>
  <style>
    :root {
      --background: #f5f6fa;
      --navbar-width: 256px;
      --navbar-width-min: 80px;
      --navbar-dark-primary: #2c3e50;
      --navbar-dark-secondary: #34495e;
      --navbar-light-primary: #ecf0f1;
      --navbar-light-secondary: #bdc3c7;
      --primary-color: #3498db;
      --success-color: #2ecc71;
      --warning-color: #f39c12;
      --danger-color: #e74c3c;
    }

    html, body {
      margin: 0;
      padding: 0;
      background: var(--background);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
    }

    /* Main Layout */
    .page-wrapper {
      display: flex;
      min-height: 100vh;
      transition: margin-left 0.3s ease;
    }

    /* Sidebar */
    #nav-bar {
      position: relative;
      height: 100vh;
      background: var(--navbar-dark-primary);
      color: var(--navbar-light-primary);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow: hidden;
      user-select: none;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      transition: width 0.3s ease;
      width: var(--navbar-width);
      z-index: 1000;
    }

    #nav-bar.minimized {
      width: var(--navbar-width-min);
    }

    #nav-bar.minimized #nav-title {
      display: none;
    }

    #nav-bar.minimized .nav-button span {
      display: none;
    }

    #nav-bar.minimized .nav-button i {
      margin-right: 0;
    }

    #nav-header {
      padding: 20px;
      display: flex;
      align-items: center;
      border-bottom: 1px solid var(--navbar-dark-secondary);
      justify-content: space-between;
    }

    #nav-title {
      font-size: 1.3rem;
      font-weight: bold;
      margin-left: 10px;
      white-space: nowrap;
      transition: opacity 0.3s ease;
    }

    .nav-toggle-label {
      cursor: pointer;
      padding: 10px;
      margin-left: auto;
    }

    #nav-toggle-burger {
      display: block;
      width: 25px;
      height: 3px;
      background: var(--navbar-light-primary);
      position: relative;
      transition: transform 0.3s ease;
    }
    
    #nav-toggle-burger::before,
    #nav-toggle-burger::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      background: inherit;
      right: 0;
      transition: transform 0.3s ease, top 0.3s ease;
    }
    
    #nav-toggle-burger::before {
      top: -8px;
    }
    
    #nav-toggle-burger::after {
      top: 8px;
    }

    #nav-bar.minimized #nav-toggle-burger {
      transform: rotate(45deg);
    }

    #nav-bar.minimized #nav-toggle-burger::before {
      top: 0;
      transform: rotate(90deg);
    }

    #nav-bar.minimized #nav-toggle-burger::after {
      top: 0;
      transform: rotate(90deg);
      opacity: 0;
    }

    #nav-content {
      padding: 15px 0;
      overflow-y: auto;
      height: calc(100vh - 150px);
    }

    .nav-button {
      padding: 12px 20px;
      display: flex;
      align-items: center;
      color: var(--navbar-light-secondary);
      cursor: pointer;
      transition: all 0.3s;
      text-decoration: none;
    }
    
    .nav-button:hover {
      background: var(--navbar-dark-secondary);
      color: var(--navbar-light-primary);
    }

    .nav-button.active {
      background: var(--navbar-dark-secondary);
      color: var(--primary-color);
      border-left: 4px solid var(--primary-color);
    }
    
    .nav-button i {
      margin-right: 10px;
      font-size: 1.1rem;
      min-width: 25px;
      text-align: center;
      transition: margin 0.3s ease;
    }
    
    .nav-separator {
      height: 1px;
      background: var(--navbar-dark-secondary);
      margin: 15px 0;
    }

    #nav-footer {
      padding: 15px;
      border-top: 1px solid var(--navbar-dark-secondary);
      text-align: center;
    }
    
    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      overflow: hidden;
      margin: 0 auto;
    }
    
    .user-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .user-name {
      margin-top: 5px;
      font-size: 0.9rem;
    }
    
    .user-role {
      font-size: 0.7rem;
      color: var(--navbar-light-secondary);
    }

    /* Main Content */
    .main-content {
      flex-grow: 1;
      padding: 20px;
      background: var(--background);
      transition: margin-left 0.3s ease;
      min-height: 100vh;
    }

    .topbar {
      background: white;
      padding: 15px 25px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .page-title {
      font-size: 1.5rem;
      font-weight: bold;
      color: #2c3e50;
      margin: 0;
    }
    
    .user-menu {
      position: relative;
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    
    .user-menu img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 10px;
    }
    
    .dropdown-menu {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 10px 0;
      min-width: 180px;
      z-index: 100;
      display: none;
    }
    
    .dropdown-menu.show {
      display: block;
    }
    
    .dropdown-menu a {
      display: block;
      padding: 8px 15px;
      color: #333;
      text-decoration: none;
      transition: all 0.3s;
      display: flex;
      align-items: center;
    }
    
    .dropdown-menu a i {
      margin-right: 8px;
      width: 20px;
      text-align: center;
    }
    
    .dropdown-menu a:hover {
      background: #f5f5f5;
      color: var(--primary-color);
    }
    
    .dropdown-menu button {
      display: flex;
      align-items: center;
      width: 100%;
      background: none;
      border: none;
      text-align: left;
      padding: 8px 15px;
      color: #333;
      text-decoration: none;
      transition: all 0.3s;
      cursor: pointer;
      font-family: inherit;
      font-size: inherit;
    }
    
    .dropdown-menu button i {
      margin-right: 8px;
      width: 20px;
      text-align: center;
    }
    
    .dropdown-menu button:hover {
      background: #f5f5f5;
      color: var(--danger-color);
    }

    /* Stats Cards */
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
    }
    
    .stat-card.primary {
      border-top: 4px solid var(--primary-color);
    }
    
    .stat-card.success {
      border-top: 4px solid var(--success-color);
    }
    
    .stat-card.warning {
      border-top: 4px solid var(--warning-color);
    }
    
    .stat-card.danger {
      border-top: 4px solid var(--danger-color);
    }
    
    .stat-title {
      font-size: 0.9rem;
      color: #7f8c8d;
      margin-bottom: 10px;
    }
    
    .stat-value {
      font-size: 1.8rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    
    .stat-change {
      font-size: 0.8rem;
    }
    
    .stat-change.positive {
      color: var(--success-color);
    }
    
    .stat-change.negative {
      color: var(--danger-color);
    }

    /* Tables */
    .section-title {
      font-size: 1.2rem;
      font-weight: bold;
      margin: 25px 0 15px;
      color: #2c3e50;
    }
    
    .data-table {
      width: 100%;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      border-collapse: collapse;
      overflow: hidden;
    }
    
    .data-table th, 
    .data-table td {
      padding: 12px 15px;
      text-align: left;
    }
    
    .data-table th {
      background: #f8f9fa;
      font-weight: bold;
      color: #34495e;
    }
    
    .data-table tr {
      border-bottom: 1px solid #eee;
    }
    
    .data-table tr:last-child {
      border-bottom: none;
    }
    
    .data-table tr:hover {
      background: #f5f6fa;
    }
    
    .status-badge {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: bold;
    }
    
    .status-badge.success {
      background: #d4edda;
      color: #155724;
    }
    
    .status-badge.warning {
      background: #fff3cd;
      color: #856404;
    }
    
    .status-badge.danger {
      background: #f8d7da;
      color: #721c24;
    }
    
    .action-btn {
      padding: 5px 10px;
      border-radius: 4px;
      border: none;
      cursor: pointer;
      font-size: 0.8rem;
      margin-left: 5px;
    }
    
    .action-btn.view {
      background: var(--primary-color);
      color: white;
    }
    
    .action-btn.edit {
      background: var(--warning-color);
      color: white;
    }
    
    .action-btn.delete {
      background: var(--danger-color);
      color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .page-wrapper {
        flex-direction: column;
      }
      
      #nav-bar {
        width: 100%;
        height: auto;
        position: fixed;
        top: 0;
        left: 0;
        height: 60px;
        overflow: hidden;
      }
      
      #nav-header {
        padding: 10px 15px;
      }
      
      #nav-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: var(--navbar-dark-primary);
        z-index: 1000;
      }
      
      #nav-bar.minimized #nav-content {
        max-height: 0;
      }

      #nav-bar.mobile-open #nav-content {
        max-height: 500px;
      }
      
      .main-content {
        padding: 15px;
        margin-top: 60px;
      }
      
      .stats-container {
        grid-template-columns: 1fr;
      }
    }

    /* Dashboard content styles */
    .dashboard-content {
      padding: 20px;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 20px;
    }

    .chart-container {
      background: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .chart-placeholder {
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f9f9f9;
      border-radius: 4px;
      color: #7f8c8d;
      font-style: italic;
    }

    .activity-feed {
      background: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .activity-item {
      padding: 10px 0;
      border-bottom: 1px solid #eee;
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-time {
      font-size: 0.8rem;
      color: #7f8c8d;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="page-wrapper">
    <!-- Sidebar -->
    @include('layout._sidebar')
    
    <div class="main-content">
    @include('layout._nab')
      <!-- Dashboard -->
       
      @yield('content')
    </div>
      
    <!-- Main Content -->
    
  
  </div>

  <script>
    // Toggle sidebar
    const navToggleLabel = document.querySelector('.nav-toggle-label');
    const navBar = document.getElementById('nav-bar');
    
    navToggleLabel.addEventListener('click', function() {
      navBar.classList.toggle('minimized');
    });
    
    // Toggle profile dropdown
    const profileDropdown = document.querySelector('.user-menu');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    profileDropdown.addEventListener('click', function(e) {
      e.stopPropagation();
      dropdownMenu.classList.toggle('show');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
      dropdownMenu.classList.remove('show');
    });
    
    // Prevent dropdown from closing when clicking inside it
    dropdownMenu.addEventListener('click', function(e) {
      e.stopPropagation();
    });
    
    // Active navigation highlighting
    const navButtons = document.querySelectorAll('.nav-button');
    navButtons.forEach(button => {
      button.addEventListener('click', function() {
        navButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
      });
    });
    
    
    // Responsive menu toggle for mobile
    const navToggleBurger = document.getElementById('nav-toggle-burger');
    if (window.innerWidth <= 768) {
      navBar.classList.add('mobile-open');
      
      navToggleLabel.addEventListener('click', function() {
        navBar.classList.toggle('mobile-open');
      });
    }
    
    // Update layout on window resize
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        navBar.classList.remove('mobile-open');
      } else {
        navBar.classList.add('mobile-open');
      }
    });
    
    // Logout button handler
    
    
  </script>
</body>
</html>