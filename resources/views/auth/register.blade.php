@extends('layout.app') 
@section('content')




    <h2>تسجيل حساب جديد</h2>
    
    
    @error('ip_address')
    <p style="color:red">{{ $message }}</p>
    @enderror

    
    <form action="  {{route('registed')}}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="username" required value="{{old('name')}}">
        
        <input type="email" name="email" placeholder="email" required value="{{old('email')}}">

        <input type="password" name="password" placeholder="password" required>
        
        <input type="password" name="confirm_password" placeholder="confirm_password" required>
        
       
        
        <a href="{{url('forget')}}">forget password </a>
        
        <button type="submit">register</button>
    </form>
    <a href="{{url('login')}}">لديك حساب؟ تسجيل الدخول</a>
    @endsection
