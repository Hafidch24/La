<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Instagram Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/app.css')}}  ">
  @stack(' styles ')
    
    
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    
    </style>
</head>
<body>
    <!-- شريط التنقل العلوي -->
    <nav class="navbar">
        <div class="logo">Instagram</div>
        <div class="search-container">
            <input type="text" class="search-input" placeholder="بحث...">
            <i class="fas fa-search search-icon"></i>
        </div>
      
    </nav>
    
    <!-- المحتوى الرئيسي -->
    <div class="container">
        <div class="posts-container">    
            @yield('center')
        </div>
    </div>
    
    <!-- شريط التنقل السفلي -->
    
    @include('user.index')
    
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تفعيل زر الإعجاب للمنشورات
        document.querySelectorAll('.post-action').forEach(action => {
            action.addEventListener('click', function() {
                if (this.classList.contains('like-btn')) {
                    this.classList.toggle('liked');
                    const icon = this.querySelector('i');
                    
                    if (this.classList.contains('liked')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        icon.style.color = 'var(--like-color)';
                        
                        // تحديث عدد الإعجابات
                        const likesElement = this.closest('.post').querySelector('.post-likes');
                        const currentLikes = parseInt(likesElement.textContent.match(/\d+/g).join(''));
                        const newLikes = currentLikes + Math.floor(Math.random() * 100) + 1;
                        likesElement.textContent = `تم الإعجاب بـ ${newLikes.toLocaleString('ar')} مرة`;
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        icon.style.color = '';
                    }
                }
            });
        });
        
        // تفعيل إضافة تعليق
        document.querySelectorAll('.comment-input').forEach(input => {
            input.addEventListener('input', function() {
                const postButton = this.parentElement.querySelector('.post-button');
                if (this.value.trim()) {
                    postButton.classList.add('active');
                } else {
                    postButton.classList.remove('active');
                }
            });
            
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && this.value.trim()) {
                    this.parentElement.querySelector('.post-button').click();
                }
            });
        });
        
        document.querySelectorAll('.post-button').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentElement.querySelector('.comment-input');
                if (input.value.trim()) {
                    // في تطبيق حقيقي، هنا سيتم إرسال التعليق للخادم
                    input.value = '';
                    this.classList.remove('active');
                }
            });
        });
        
        // تفعيل الإعجاب بالضغط المزدوج على الصورة
        document.querySelectorAll('.post-image').forEach(image => {
            image.addEventListener('dblclick', function() {
                const likeBtn = this.closest('.post').querySelector('.like-btn');
                likeBtn.classList.add('liked');
                
                const icon = likeBtn.querySelector('i');
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = 'var(--like-color)';
                
                // تحديث عدد الإعجابات
                const likesElement = this.closest('.post').querySelector('.post-likes');
                const currentLikes = parseInt(likesElement.textContent.match(/\d+/g).join(''));
                const newLikes = currentLikes + Math.floor(Math.random() * 100) + 1;
                likesElement.textContent = `تم الإعجاب بـ ${newLikes.toLocaleString('ar')} مرة`;
            });
        });
        
        // تفعيل الإعجاب بالضغط المزدوج على الفيديو
        document.querySelectorAll('.reel-video').forEach(video => {
            video.addEventListener('dblclick', function() {
                const likeAnimation = this.closest('.reel').querySelector('.like-animation');
                likeAnimation.style.opacity = '1';
                likeAnimation.style.animation = 'likeEffect 1s ease-in-out';
                
                setTimeout(() => {
                    likeAnimation.style.opacity = '0';
                    likeAnimation.style.animation = '';
                }, 1000);
                
                // تحديث عدد الإعجابات
                const likeElement = this.closest('.reel').querySelector('.reel-action.like');
                const currentLikes = parseInt(likeElement.querySelector('span').textContent.replace(/\D/g, ''));
                likeElement.querySelector('span').textContent = (currentLikes + 1).toLocaleString('ar') + 'K';
            });
        });
        
        // شريط تقدم الفيديو
        document.querySelectorAll('.reel-video').forEach(video => {
            const progressBar = video.closest('.reel').querySelector('.video-progress-bar');
            
            video.addEventListener('timeupdate', function() {
                const percent = (video.currentTime / video.duration) * 100;
                progressBar.style.width = percent + '%';
            });
            
            video.addEventListener('ended', function() {
                progressBar.style.width = '0%';
                setTimeout(() => {
                    video.play();
                }, 500);
            });
        });
        
        // عرض القصص عند النقر عليها
        document.querySelectorAll('.story').forEach(story => {
            story.addEventListener('click', function() {
                if (!this.classList.contains('story-viewed')) {
                    this.classList.add('story-viewed');
                    
                    // إضافة الحدود الملونة للقصة
                    this.querySelector('.story-avatar').style.background = 'var(--story-gradient)';
                }
            });
        });
        
        // تفعيل شريط البحث
        const searchInput = document.querySelector('.search-input');
        const searchIcon = document.querySelector('.search-icon');
        
        searchIcon.addEventListener('click', () => {
            searchInput.focus();
        });
        
        // تبديل الصفحات
        document.querySelectorAll('.nav-icon').forEach(icon => {
            icon.addEventListener('click', function() {
                document.querySelectorAll('.nav-icon').forEach(i => {
                    i.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>