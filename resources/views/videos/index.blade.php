
 
@extends('layouts2.app')
@section('') view all @endsection
@section('center')
 
 
 
     <div class="container reels-container mt-5 pt-5">
        
        
        <!-- Reel 1: طبيعة ساحرة -->
 @foreach($videos as $video)
        <div class="reel position-relative mb-3 overflow-hidden bg-black rounded-3">
        <div class="video-progress">
                <div class="video-progress-bar" id="progress1"></div>
            </div>
           <video class="reel-video w-100 h-100 object-fit-cover" id="video1" controls autoplay muted loop>
                <source src="{{ asset($video->path) }}" type="video/mp4">
            </video>
            <div class="like-animation">❤️</div>
            
            <div class="position-absolute top-0 start-0 w-100 p-3">
                
            </div>
            
            <div class="reel-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white d-flex justify-content-between">
                <div class="w-75">
                    <div class="d-flex align-items-center mb-2">
                        <div class="reel-avatar rounded-circle me-2">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle" width="36" height="36">
                        </div>
      <div class="reel-username fw-bold">{{$video->user->name }} </div>
                    </div>
                    <div class="reel-caption mb-1"> {{$video->title
                  }}  </div>
                    <div class="reel-tags text-primary mb-1">#طبيعة #محيط #سفر #جمال</div>
                    <div class="reel-audio d-flex align-items-center">
                        <i class="fas fa-music me-1"></i>
                        أصوات المحيط - أصوات الطبيعة
                    </div>
                </div>
                
                <div class="reel-actions d-flex flex-column align-items-center position-absolute end-0 bottom-0 mb-5 me-3 gap-3">
                    <div class="reel-action like d-flex flex-column align-items-center">
                        <i class="far fa-heart fs-4"></i>
                        <span class="fs-7">67.2K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-comment fs-4"></i>
                        <span class="fs-7">2.1K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-paper-plane fs-4"></i>
                        <span class="fs-7">مشاركة</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="fas fa-ellipsis-h fs-4"></i>
                    </div>
                </div>
            </div>
        
        </div>
  @endforeach
        
        
        {{--
        <!-- Reel 2: رياضة وتحدي -->
        <div class="reel position-relative mb-3 overflow-hidden bg-black rounded-3">
            <div class="video-progress">
                <div class="video-progress-bar" id="progress2"></div>
            </div>
            <video class="reel-video w-100 h-100 object-fit-cover" id="video2" controls autoplay muted loop>
                <source src="https://assets.mixkit.co/videos/preview/mixkit-man-under-multicolored-lights-1237-large.mp4" type="video/mp4">
            </video>
            <div class="like-animation">❤️</div>
            
            <div class="position-absolute top-0 start-0 w-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <button class="btn btn-primary btn-sm py-1 px-3">متابعة</button>
                    <button class="btn btn-secondary btn-sm rounded-circle p-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="reel-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white d-flex justify-content-between">
                <div class="w-75">
                    <div class="d-flex align-items-center mb-2">
                        <div class="reel-avatar rounded-circle me-2">
                            <img src="https://randomuser.me/api/portraits/men/22.jpg" class="rounded-circle" width="36" height="36">
                        </div>
                        <div class="reel-username fw-bold">رياضي_متطرف</div>
                    </div>
                    <div class="reel-caption mb-1">تحدي جديد في التزلج على اللوح 🤙</div>
                    <div class="reel-tags text-primary mb-1">#رياضة #تزلج #تحدي #مغامرة</div>
                    <div class="reel-audio d-flex align-items-center">
                        <i class="fas fa-music me-1"></i>
                        الصوت الأصلي - رياضة متطرفة
                    </div>
                </div>
                
                <div class="reel-actions d-flex flex-column align-items-center position-absolute end-0 bottom-0 mb-5 me-3 gap-3">
                    <div class="reel-action like d-flex flex-column align-items-center">
                        <i class="far fa-heart fs-4"></i>
                        <span class="fs-7">45.8K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-comment fs-4"></i>
                        <span class="fs-7">3.4K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-paper-plane fs-4"></i>
                        <span class="fs-7">مشاركة</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="fas fa-ellipsis-h fs-4"></i>
                    </div>
                </div>
            </div>
        
        </div>
        
        <!-- Reel 3: فن وإبداع -->
        <div class="reel position-relative mb-3 overflow-hidden bg-black rounded-3">
            <div class="video-progress">
                <div class="video-progress-bar" id="progress3"></div>
            </div>
            <video class="reel-video w-100 h-100 object-fit-cover" id="video3" controls autoplay muted loop>
                <source src="https://assets.mixkit.co/videos/preview/mixkit-a-girl-blowing-a-bubble-gum-at-an-amusement-park-1226-large.mp4" type="video/mp4">
            </video>
            <div class="like-animation">❤️</div>
            
            <div class="position-absolute top-0 start-0 w-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <button class="btn btn-primary btn-sm py-1 px-3">متابعة</button>
                    <button class="btn btn-secondary btn-sm rounded-circle p-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="reel-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white d-flex justify-content-between">
                
                <div class="w-75">
                    <div class="d-flex align-items-center mb-2">
                        <div class="reel-avatar rounded-circle me-2">
                            <img src="https://randomuser.me/api/portraits/women/12.jpg" class="rounded-circle" width="36" height="36">
                        </div>
                        <div class="reel-username fw-bold">فنانة_رقمية</div>
                    </div>
                    <div class="reel-caption mb-1">تجربة فنية في عالم النيون والإضاءة ✨</div>
                    <div class="reel-tags text-primary mb-1">#فن #إبداع #رقمي #فنان</div>
                    <div class="reel-audio d-flex align-items-center">
                        <i class="fas fa-music me-1"></i>
                        الصوت الأصلي - فنانة_رقمية
                    </div>
                </div>
                
                
                
                <div class="reel-actions d-flex flex-column align-items-center position-absolute end-0 bottom-0 mb-5 me-3 gap-3">
                    <div class="reel-action like d-flex flex-column align-items-center">
                        <i class="far fa-heart fs-4"></i>
                        <span class="fs-7">24.5K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-comment fs-4"></i>
                        <span class="fs-7">1.2K</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="far fa-paper-plane fs-4"></i>
                        <span class="fs-7">مشاركة</span>
                    </div>
                    <div class="reel-action d-flex flex-column align-items-center">
                        <i class="fas fa-ellipsis-h fs-4"></i>
                    </div>
                </div>
           
            </div>
        
        
        </div>
    
    
    --}}
    
    
    </div>
    
    
    
    @endsection
    
    









{{--
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الفيديوهات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">قائمة الفيديوهات</h1>
        <a href="{{ route('videos.create') }}" class="btn btn-primary mb-3">تحميل فيديو جديد</a>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            @foreach($videos as $video)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $video->title }}</h5>
                            <a href="{{ route('videos.show', $video) }}" class="btn btn-info">مشاهدة</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>

--}}