<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CaptchatController extends Controller
{
    public function showForm()
    {
        $num1 = rand(1, 4);
        $num2 = rand(1, 4);
        $operator = rand(0, 1) ? '+' : '-';

        $question = "$num1 $operator $num2";
        $answer = $operator === '+' ? $num1 + $num2 : $num1 - $num2;

        Session::put('captcha', $answer);

        return view('form', compact('question'));
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'captcha' => 'required|string',
        ]);

        if ((int)$request->captcha !== Session::get('captcha')) {
            return back()->withErrors(['captcha' => 'إجابة الكابتشا غير صحيحة'])->withInput();
        }

        

        return back()->with('success', 'تم التحقق وتم حفظ المستخدم!');
    }
}




/**
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CaptchatController extends Controller
{
    public function showForm()
    {
        return view('form');
    }

    public function generateCaptcha()
    {
        $code = '';
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($i = 0; $i < 6; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        Session::put('captcha', $code);

        // إنشاء صورة
        $image = imagecreate(150, 50);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);
        $lineColor = imagecolorallocate($image, 200, 200, 200);

        // نص الكابتشا
        imagestring($image, 5, 20, 15, $code, $textColor);

        // ضوضاء
        for ($i = 0; $i < 5; $i++) {
            imageline($image, rand(0, 150), rand(0, 50), rand(0, 150), rand(0, 50), $lineColor);
        }

        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();

        imagedestroy($image);

        return response($imageData)->header('Content-Type', 'image/png');
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'captcha' => 'required|string',
        ]);

        if (strtoupper($request->captcha) !== Session::get('captcha')) {
            return back()->withErrors(['captcha' => 'رمز الكابتشا غير صحيح'])->withInput();
        }

        return back()->with('success', 'تم التحقق بنجاح!');
    }
}**/
