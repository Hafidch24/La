<div id="nav-bar">
      <div id="nav-header">
        <h1 id="nav-title">Admin Panel</h1>
        <label for="nav-toggle" class="nav-toggle-label">
          <span id="nav-toggle-burger"></span>
        </label>
      </div>
      
      <!-- جانبية  -->
      <div id="nav-content">
        <a href="{{route('admin.dashboard')}}" class="nav-button active">
          <i class="fas fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
        
      <a href="{{route('users')}}" class="nav-button">
          <i class="fas fa-users"></i>
          <span>Users</span>
        </a>
        
        <a href="{{route('video_s')}}" class="nav-button">
          <i class="fas fa-shopping-cart"></i>
          <span>Orders</span>
        </a>
        
        <a href="#" class="nav-button">
          <i class="fas fa-boxes"></i>
          <span>Products</span>
        </a>
        
        <div class="nav-separator"></div>
        
        
        <a href="#" class="nav-button">
          <i class="fas fa-cog"></i>
          <span>Settings</span>
        </a>
      </div>
      
      
    </div>