<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>اختبار كابتشا بالصور</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            background-color: #f0f4f8;
            padding: 30px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .captcha-images {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .captcha-images label {
            display: block;
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
        }

        .captcha-images label:hover {
            border-color: #007bff;
        }

        .captcha-images input {
            display: none;
        }

        .captcha-images img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        button {
            margin-top: 25px;
            padding: 10px 25px;
            font-size: 16px;
            background-color: #007bff;
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            color: green;
        }
    </style>
</head>
<body>

    <h2>{{ $question }}</h2>

    @if(session('message'))
        <div class="message">{{ session('message') }}</div>
    @endif

    <form method="POST" action="/captcha">
        @csrf
        <div class="captcha-images">
            @foreach ($images as $filename => $label)
                <label>
                    <input type="radio" name="captcha" value="{{ $filename }}">
                    {{--
           <img src="{{ asset('images/captcha/' . $filename) }}"
           alt="{{ $label }}">
           --}}
           <img src="/images/captcha/{{ $filename }}" alt="{{ $label }}" width="150" height="150">

<img src="/images/captcha/tiger.jpeg" width="150" height="150">


                </label>
            @endforeach
        </div>

        <button type="submit">تحقق</button>
    </form>

</body>
</html>
