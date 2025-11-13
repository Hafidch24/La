<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Video;
use Str;
use Hash;
use Auth;
use Mail;
use App\Mail\forgetPassword;
use App\Http\Requests\ResetPassword;



class UserController extends Controller
{
  
  
  public function dashboard()
    {
      return view('user.dashboard');
        //return view('user.dashboard');
    }
    
    public function ind(){
      return view('admin.dashboard');
    }
    
    
    
    public function index()
    {
      return view('user.index');
    }
    
    public function profile(){
      return view('user.profile');
    }
    
    public function video_s(){
      return view('admin.videos');
    // return 'video_s';
    }
    public function usersd(){
      return view('admin.users');
    // return 'video_s';
    }
    
    
  
  
}
