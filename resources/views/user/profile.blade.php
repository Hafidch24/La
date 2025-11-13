@extends('layout3.app')
@section('') view all @endsection
@section('profile')

    
   
   <!-- معلومات البروفايل -->
   <section class="profile-info">
        
        <div class="profile-top">
            <div class="profile-img">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="صورة البروفايل">
            </div>
            <div class="stats">
                <div class="stat">
                    <div class="stat-number">15</div>
                    <div class="stat-label">منشورات</div>
                </div>
                <div class="stat">
                    <div class="stat-number">1.2K</div>
                    <div class="stat-label">متابعون</div>
                </div>
                <div class="stat">
                    <div class="stat-number">350</div>
                    <div class="stat-label">متابَعون</div>
                </div>
            </div>
        </div>
        
        <div class="profile-details">
            <div class="username">
              {{ auth()->user()->name }}
               </div>
            <div class="bio">مصممة جرافيك ✨ | شغوفة بالفن والتصوير | أعشق السفر واكتشاف أماكن جديدة حول العالم 🌍</div>
            <a href="#" class="link">www.sarah-design.com</a>
        </div>
        
        <div class="actions">
            <button class="btn btn-primary">متابعة</button>
            <button class="btn btn-secondary">رسالة</button>
            <button class="btn btn-icon"><i class="fa-solid fa-user-plus"></i></button>
        </div>
    </section>
    
    <!-- التبويبات -->
  <div class="tabs">
        <div class="tab active">
            <i class="fa-solid fa-table-cells"></i>
        </div>
        <div class="tab">
            <i class="fa-solid fa-film"></i>
        </div>
        <div class="tab">
            <i class="fa-solid fa-tag"></i>
        </div>
    </div>
    
    <!-- شبكة الفيديوهات -->
  <!-- شبكة الفيديوهات -->
<div class="grid">
    @forelse(auth()->user()->video as $video)
        <div class="grid-item">
            <video class="reel-video" controls autoplay muted loop>
                <source src="{{ asset($video->path) }}" type="video/mp4">
            </video>
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="alert alert-info">
                لم تقم برفع أي فيديوهات حتى الآن.
            </div>
        </div>
    @endforelse
</div>
  
  
  
  
  
  {{--
  <div class="grid">
        <!-- فيديوهات/صور البروفايل -->
       
       
        <div class="grid-item">
        @if(auth()->user()->video->count() > 0)
          
             @foreach(auth()->user()->video as $video)
          
              <video class="reel-video" controls autoplay muted loop>
            <source src="{{ asset($video->path) }} " type="video/mp4">
                    </video>
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
            
            @endforeach
       @else
                    <div class="alert alert-info">
                        لم تقم برفع أي فيديوهات حتى الآن.
                    </div>
       
   @endif
       
        </div>
        <!--
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=2" alt="فيديو 2">
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
        </div>
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=3" alt="فيديو 3">
        </div>
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=4" alt="فيديو 4">
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
        </div>
        
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=5" alt="فيديو 5">
        </div>
        
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=6" alt="فيديو 6">
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
        </div>
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=7" alt="فيديو 7">
        </div>
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=8" alt="فيديو 8">
            <div class="video-icon"><i class="fa-solid fa-play"></i></div>
        </div>
        
        <div class="grid-item">
            <img src="https://picsum.photos/500/500?random=9" alt="فيديو 9">
        </div>
   -->
   
    </div>
    
    
     
 
        
       --}}
    
    
    
    
    
    
    @endsection