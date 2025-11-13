

{{--
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشاهدة الفيديو</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">{{ $video->title }}</h1>
        <div class="d-flex justify-content-center">
            <video width="640" height="480" controls>
                <source src="{{ asset('storage/' . $video->path) }}" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو.
            </video>
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('videos.index') }}" class="btn btn-secondary">العودة للقائمة</a>
        </div>
    </div>
</body>
</html>

--}}