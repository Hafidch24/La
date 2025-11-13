<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بروفايل إنستجرام</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
   <link rel="stylesheet" href="{{ asset('css/app.css')}}  ">
  @stack(' styles ')
   
   
   
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        
        body {
            background-color: #fafafa;
            color: #262626;
            max-width: 500px;
            margin: 0 auto;
            position: relative;
            min-height: 100vh;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        /* الترويسة */
        
        :root {
            --primary-color: #0095f6;
            --secondary-color: #385185;
            --text-dark: #262626;
            --text-gray: #8e8e8e;
            --border-color: #dbdbdb;
            --bg-light: #fafafa;
            --bg-white: #ffffff;
            --story-gradient: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            --like-color: #ed4956;
            --reels-bg: #000;
            --navbar-height: 60px;
            --bottom-nav-height: 60px;
        }
        
        
    /* شريط التنقل العلوي */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            height: var(--navbar-height);
        }
        
        .logo {
            font-family: 'Billabong', cursive;
            font-size: 28px;
            font-weight: normal;
            margin-top: 5px;
        }
        
        .nav-icons {
            display: flex;
            gap: 20px;
            font-size: 22px;
            color: var(--text-dark);
        }
        
        .nav-icons i {
            cursor: pointer;
        }
        
        
        /* معلومات البروفايل */
        
         .icons {
            display: flex;
            gap: 20px;
            font-size: 24px;
        }
        .profile-info {
            padding: 64px 15px;
            background: white;
        }
        
        .profile-top {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            justify-content: center;
            align-items: center;
        }
        
        .profile-img {
            width: 90px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #e1306c;
            padding: 3px;
            background: white;
        }
        
        .profile-img img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            width: 100%;
            text-align: center;
        }
        
        .stat-number {
            font-weight: 700;
            font-size: 18px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #8e8e8e;
        }
        
        .profile-details {
            margin-bottom: 15px;
        }
        
        .username {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .bio {
            font-size: 14px;
            line-height: 1.4;
            color: #262626;
            margin-bottom: 10px;
        }
        
        .link {
            color: #00376b;
            font-weight: 500;
            font-size: 14px;
        }
        
        .actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }
        
        .btn {
            flex: 1;
            padding: 8px 0;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #0095f6;
            color: white;
        }
        
        .btn-secondary {
            background: #efefef;
            color: #262626;
        }
        
        .btn-icon {
            background: #efefef;
            width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        
        /* التبويبات */
        .tabs {
            display: flex;
            justify-content: space-around;
            border-top: 1px solid #dbdbdb;
            background: white;
            margin-top: 10px;
        }
        
        .tab {
            padding: 15px 0;
            font-size: 13px;
            font-weight: 600;
            color: #8e8e8e;
            position: relative;
            cursor: pointer;
        }
        
        .tab.active {
            color: #262626;
        }
        
        .tab.active::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: #262626;
        }
        
        /* شبكة الفيديوهات */
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2px;
            margin-bottom: 60px;
        }
        
        .grid-item {
            aspect-ratio: 1/1;
            position: relative;
            overflow: hidden;
        }
        
        .grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .grid-item:hover img {
            transform: scale(1.05);
        }
        
        .video-icon {
            position: absolute;
            top: 10px;
            left: 10px;
            color: white;
            font-size: 20px;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }
        
        /* شريط التنقل السفلي */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 100%;
            max-width: 500px;
            display: flex;
            justify-content: space-around;
            background: white;
            border-top: 1px solid #dbdbdb;
            padding: 10px 0;
            z-index: 100;
        }
        
        .nav-icon {
            font-size: 24px;
            color: #8e8e8e;
        }
        
        .nav-icon.active {
            color: #262626;
        }
        
        .nav-profile {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1px solid #262626;
        }
        
        /* تأثيرات للفيديوهات */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .grid-item:hover {
            animation: pulse 0.5s ease;
        }
        
        /* خطوط مخصصة */
        @font-face {
            font-family: 'Billabong';
            src: url('https://cdn.rawgit.com/milktronics/beaglegr.am/master/public/fonts/billabong-webfont.eot');
            src: url('https://cdn.rawgit.com/milktronics/beaglegr.am/master/public/fonts/billabong-webfont.eot?#iefix') format('embedded-opentype'),
                 url('https://cdn.rawgit.com/milktronics/beaglegr.am/master/public/fonts/billabong-webfont.woff') format('woff'),
                 url('https://cdn.rawgit.com/milktronics/beaglegr.am/master/public/fonts/billabong-webfont.ttf') format('truetype'),
                 url('https://cdn.rawgit.com/milktronics/beaglegr.am/master/public/fonts/billabong-webfont.svg#billabongregular') format('svg');
            font-weight: normal;
            font-style: normal;
        }
        
        /* التجاوب مع الشاشات الصغيرة */
        @media (max-width: 500px) {
            body {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <!-- الترويسة -->
  <nav class="navbar">
        <div class="logo">Instagram</div>
        
        
      <div class="icons">
       
  <form id="form_lo" method="POST" action="{{ route('logout') }}">
    @csrf
    
    <i class="fa-solid fa-right-from-bracket" onclick="document.getElementById('form_lo').submit()" ></i> 
       </form>
      
  </div>
    </nav>
    
    
    
    <!-- معلومات البروفايل -->

    
    @yield('profile')
    
    
    
    <!-- شريط التنقل السفلي -->

        
    

    
    @include('user.index')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        // إضافة تفاعل بسيط للتبويبات
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // تغيير لون الأيقونات عند النقر
        document.querySelectorAll('.nav-icon').forEach(icon => {
            icon.addEventListener('click', function() {
                document.querySelectorAll('.nav-icon').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>