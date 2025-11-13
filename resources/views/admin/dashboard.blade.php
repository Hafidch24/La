@extends('layout.backed')
@section('') view all @endsection
@section('content')

      
      <!-- Stats Cards -->
      <div class="stats-container">
        <div class="stat-card primary">
          <div class="stat-title">Total Users</div>
          <div class="stat-value">2,548</div>
          <div class="stat-change positive"><i class="fas fa-arrow-up"></i> 12.5% since last month</div>
        </div>
        
        <div class="stat-card success">
          <div class="stat-title">Revenue</div>
          <div class="stat-value">$24,680</div>
          <div class="stat-change positive"><i class="fas fa-arrow-up"></i> 8.2% since last month</div>
        </div>
        
        <div class="stat-card warning">
          <div class="stat-title">Pending Orders</div>
          <div class="stat-value">128</div>
          <div class="stat-change negative"><i class="fas fa-arrow-down"></i> 3.4% since last month</div>
        </div>
        
        <div class="stat-card danger">
          <div class="stat-title">Support Tickets</div>
          <div class="stat-value">42</div>
          <div class="stat-change positive"><i class="fas fa-arrow-up"></i> 5.7% since last month</div>
        </div>
      </div>
      
      <!-- Dashboard Content -->
     
      
      
      <!-- Recent Orders Table -->
      <h3 class="section-title">Recent Orders</h3>
      <table class="data-table">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>#ORD-7842</td>
            <td>John Smith</td>
            <td>Jun 25, 2023</td>
            <td>$245.99</td>
            <td><span class="status-badge success">Completed</span></td>
            <td>
              <button class="action-btn view"><i class="fas fa-eye"></i></button>
              <button class="action-btn edit"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
          <tr>
            <td>#ORD-7841</td>
            <td>Emma Johnson</td>
            <td>Jun 24, 2023</td>
            <td>$120.50</td>
            <td><span class="status-badge warning">Processing</span></td>
            <td>
              <button class="action-btn view"><i class="fas fa-eye"></i></button>
              <button class="action-btn edit"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
          <tr>
            <td>#ORD-7840</td>
            <td>Robert Brown</td>
            <td>Jun 24, 2023</td>
            <td>$89.99</td>
            <td><span class="status-badge danger">Cancelled</span></td>
            <td>
              <button class="action-btn view"><i class="fas fa-eye"></i></button>
              <button class="action-btn edit"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
          <tr>
            <td>#ORD-7839</td>
            <td>Lisa Anderson</td>
            <td>Jun 23, 2023</td>
            <td>$342.75</td>
            <td><span class="status-badge success">Completed</span></td>
            <td>
              <button class="action-btn view"><i class="fas fa-eye"></i></button>
              <button class="action-btn edit"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
          <tr>
            <td>#ORD-7838</td>
            <td>David Wilson</td>
            <td>Jun 22, 2023</td>
            <td>$156.30</td>
            <td><span class="status-badge warning">Processing</span></td>
            <td>
              <button class="action-btn view"><i class="fas fa-eye"></i></button>
              <button class="action-btn edit"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>




@endsection