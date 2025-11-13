<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نموذج بكابتشا رقمية (زر اختيار)</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            padding: 50px;
        }

        .container {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            width: 320px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .captcha-options {
            margin-top: 15px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .captcha-options button {
            padding: 10px;
            font-size: 16px;
            border: none;
            background: #2196f3;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .captcha-options button:hover {
            background: #0d8ae2;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }

        .success {
            color: green;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>نموذج مع كابتشا</h2>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('form.submit') }}">
            @csrf

            <label>اسم المستخدم:</label>
            <input type="text" name="username" value="{{ old('username') }}" required>

            <label>اختر الإجابة الصحيحة: {{ $question }} = ؟</label>

            <div class="captcha-options">
                @for ($i = 1; $i <= 8; $i++)
                    <button type="submit" name="captcha" value="{{ $i }}">{{ $i }}</button>
                @endfor
            </div>
        </form>
    </div>
</body>
</html>
