@extends('layout.app')
@section('') view all @endsection
@section('content')
  
  
    <h2>تسجيل الدخول</h2>
    @if(session('success')) <p>{{ session('success') }}</p> @endif
    <span style="color:red;">{{$errors->first('password')}}</span>
        <span style="color:red;">{{$errors->first('confirm_password')}}</span>
    <form action="{{ url('reset_post/'.$token) }}" method="post">

      
      @csrf
      
      
      <input type="password" name="password" placeholder="password" required>
      
      <input type="password" name="confirm_password" placeholder="password" required>
    
    
      <button type="submit">reset password</button>
    </form>
    
  
  
  

  
  @endsection