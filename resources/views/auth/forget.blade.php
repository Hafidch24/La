
@extends('layout.app')
@section('') view all @endsection
@section('content')


  <h2>استرجاع كلمة مرور</h2>
      @if(session('success')) <p style="color:red">{{ session('success') }}</p> @endif
      
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif
      
    <form action="{{route('forget.post')}}" method="POST">
      @csrf
      <input type="email" name="email" value="{{old('email')}}" placeholder="البريد الإلكتروني" required>
      <a href="{{url('login')}}">login</a>
      <button type="submit">forget password</button>
    </form>
    
    <a href="{{url('register')}}">ليس لديك حساب؟ سجل الآن</a>
  @endsection