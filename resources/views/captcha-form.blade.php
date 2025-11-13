<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نموذج مع كابتشا مخصصة</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 50px; display: flex; justify-content: center; }
        .box { background: white; padding: 20px; width: 300px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        input { width: 100%; padding: 8px; margin-top: 10px; }
        img { margin-top: 10px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h3>نموذج دخول</h3>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ url('/form-submit') }}">
            @csrf

            <label>اسم المستخدم:</label>
            <input type="text" name="username" value="{{ old('username') }}" required>
            @error('username')<div class="error">{{ $message }}</div>@enderror

            <label>رمز التحقق:</label>
            <img src="{{ url('/captcha-image') }}" alt="captcha" onclick="this.src='{{ url('/captcha-image') }}?'+Math.random();" title="انقر للتحديث" />
            <input type="text" name="captcha" required placeholder="أدخل الرمز الظاهر">
            @error('captcha')<div class="error">{{ $message }}</div>@enderror

            <button type="submit" style="margin-top:15px;">إرسال</button>
        </form>
    </div>
</body>
</html>
