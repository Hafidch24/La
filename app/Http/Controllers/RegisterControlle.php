<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\video;
use Str;
use Hash;
use Auth;
use Mail;
use App\Mail\forgetPassword;
use App\Http\Requests\ResetPassword;
use Illuminate\Support\Facades\Storage;

class RegisterControlle extends Controller
{
    public function showRegister() {
        return view('auth.register');
    }

  /*  public function registed(Request $request) {
      
        
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|confirmed|min:6',
    ]);

    $user = User::create([
        'name' => trim($validatedData['name']),
        'email' => trim($validatedData['email']),
        'password' => Hash::make($validatedData['password']),
        'remember_token' => Str::random(50),
    ]);

    return redirect('/login')->with('success', 'register successfully');


        
        
        
        
        

   /** User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);*

//        return redirect()->route('login')->with('success', 'تم التسجيل بنجاح! سجل الدخول الآن.');
    
      
      
      
      
      
      
      
      
      
      
      
    }
*/
public function registed(Request $request){
      
      
      /**
$user = request()->validate([
      'name' => 'required',
      'email' => 'required|unique:users',
      'password' => 'required|min:6',
      'confirm_password' => 'required_with:password|same:password|min:6'
        
        ]);
    
    
  
   $existingUser = User::where('ip_address', $user->ip())->first();
      
    if ($existingUser) {
      return redirect()->back()->withErrors(['ip_address' => 'IP']);
        }
      
      
      
      $user = new User;
      
      $user->name = trim($request->name);
      $user->email  = trim($request->email);
      
      $user->password = Hash::make($request->password);
      $user->ip_address =  $request->ip();
      $user->remember_token = Str::random(50);
      
      $user->save();
      **/
      
      // مستعمل
      
      $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users',
        'password' => 'required|min:6',
        'confirm_password' => 'required_with:password|same:password|min:6'
    ]);

    // تحقق من عنوان IP
  /*  $existingUser = User::where('ip_address', $request->ip())->first();
    if ($existingUser) {
        return redirect()->back()->withErrors(['ip_address' => 'تم التسجيل مسبقاً من هذا الـ IP']);
    }
*/

    $user = new User;
    $user->name = trim($request->name);
    $user->email = trim($request->email);
    $user->password = Hash::make($request->password);
    $user->ip_address = $request->ip();
    $user->remember_token = Str::random(50);
    $user->save();
      
      
      
      
      return redirect('login')->with('success', 'register successfully');
      
      
    }
    


    public function showLogin() 
    {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
       $request->session()->regenerate();
       
          
       if(Auth()->User()->is_rols == '1'){
          return redirect()->intended('admin/admin/dashboard');
         // return redirect()->route('admin.dashboard');
          
        }else if(Auth()->User()->is_rols == '0'){
          return redirect()->intended('user/dashboard');
        }
       // 
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة',
        ]);
    }


  public function forget(){
      $data['meta_title'] = 'forget';
      return view('auth.forget', $data);
    }
    
    
  public function forgeted(Request $request){
      //return('ffg');
     // dd($request)->all();
  $count = User::where('email', '=', $request->email)->count();
  // عند يوجد email صحيح في قاعدة بيانات يعطني 1  
  //عند لم يوجد email صحيح في قاعدة بيانات يعطيني 0
   //dd($count);
   
   if($count > 0){
    $user = User::where('email', '=', $request->email)->first();
     $user->save();

// mail start     
// اسم مساهو في                App/Mail/forgetPassword

 Mail::to($user->email)->send(new forgetPassword($user));

//mail end




  return redirect()->back()->with('success', 'password has been reset');


  
  
   }else{

    return redirect()->back()->with('error', 'email not found');
    
   }
   
   
    
    
    }



  public function res_tok(Request $request, $token)
{
  $user = User::where('remember_token', '=', $token);
  
  if($user->count() == 0)
  {
  abort(403);
  }
  $user = $user->first();
  $data['token'] = $token;
  $data['meta_title'] = 'forget password';
  return view('auth.reset', $data);


}


public function reset_post($token, ResetPassword $request){
  $user = User::where('remember_token', '=', $token);
  
  if($user->count() == 0)
  {
  abort(403);
  }
  $user = $user->first();
  $user->password = Hash::make($request->password);
  $user->remember_token = Str::random(50);
  $user->save();
  
  return redirect('login')->with('success', 'successfully password reset');
}





//logout

 public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    



}





    









/**
class RegisterControlle extends Controller
{
    //
    
    public function register()
    {
      $data['meta_title'] = 'register';
      return view('auth.register', $data);
    }
    
    public function registed(Request $request){
      
      
      /**
$user = request()->validate([
      'name' => 'required',
      'email' => 'required|unique:users',
      'password' => 'required|min:6',
      'confirm_password' => 'required_with:password|same:password|min:6'
        
        ]);
    
    
  
   $existingUser = User::where('ip_address', $user->ip())->first();
      
    if ($existingUser) {
      return redirect()->back()->withErrors(['ip_address' => 'IP']);
        }
      
      
      
      $user = new User;
      
      $user->name = trim($request->name);
      $user->email  = trim($request->email);
      
      $user->password = Hash::make($request->password);
      $user->ip_address =  $request->ip();
      $user->remember_token = Str::random(50);
      
      $user->save();
      **/
      
      // مستعمل
      /**
      $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users',
        'password' => 'required|min:6',
        'confirm_password' => 'required_with:password|same:password|min:6'
    ]);

    // تحقق من عنوان IP
    $existingUser = User::where('ip_address', $request->ip())->first();
    if ($existingUser) {
        return redirect()->back()->withErrors(['ip_address' => 'تم التسجيل مسبقاً من هذا الـ IP']);
    }

    $user = new User;
    $user->name = trim($request->name);
    $user->email = trim($request->email);
    $user->password = Hash::make($request->password);
    $user->ip_address = $request->ip();
    $user->remember_token = Str::random(50);
    $user->save();
      
      
      
      
      return redirect('login')->with('success', 'register successfully');
      
      
    }
    
    
    
    public function login(){
    $data['meta_title'] = 'login';  
      return view('auth.login', $data);
    }
    
    **/
    
    /// غير مستعملة
    /**
    public function logined(Request $request){
  
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        // تسجيل الدخول ناجح
        return redirect('login')->with('error', 'no email check');
    } else {
        return redirect()->back()->with('error', 'البيانات المدخلة غير صحيحة');
    }

  
           
    }
**/    
    
    
    
    
    
    //مستعمل
    /**
    public function logined(Request $request)
{
    $request->validate([
        'email' => 'required|string|email',
        'password' => 'required'
    ]);

    $credentials = $request->only(['email', 'password']);

    if (Auth::attempt($credentials)) {
        
    $request->session()->regenerate();
     
    return redirect()->intended('dashboard');   
        
        
      // echo "dashboard";
            die();
    } else {
        return back()->with('error', 'Invalid email or password');
    }
}

    
    
    
    public function forget(){
      $data['meta_title'] = 'forget';
      return view('forget', $data);
    }
    
    
    public function forgeted(){
      return('ffg');
    }
    
    //public function post_layout(){
     // return('ffg');
   // }
    
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    
    
    public function dashboard() {
        return view('dashboard');
    }
    
    **
}
 * 
**/
