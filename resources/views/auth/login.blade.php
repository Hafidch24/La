  
  
@extends('layout.app')
@section('') view all @endsection
@section('content')
  
  
    <h2>تسجيل الدخول</h2>
    @if(session('success')) <p>{{ session('success') }}</p> @endif 
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif 
    
    <form action="{{route('login.post')}}" method="post">
      @csrf
      <input type="email" name="email" placeholder="email" required>
      
      
    
      <input type="password" name="password" placeholder="password " required>
      
    
    
      <a href="{{url('forget')}}">نسيت كلمة المرور؟</a>
      <button type="submit">تسجيل الدخول</button>
    </form>
    <a href="{{url('register')}}">ليس لديك حساب؟ سجل الآن</a>
  
  
  

  
  @endsection