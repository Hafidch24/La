@extends('layout.backed')
@section('') view all @endsection
@section('content')
  <!-- Recent Orders Table -->
  <h3 class="section-title"> ادارة مستخدمين</h3>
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
        </tbody>
      </table>




@endsection