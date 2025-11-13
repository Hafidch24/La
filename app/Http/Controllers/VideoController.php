<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Str;

class VideoController extends Controller
{
    public function create()
    {
        return view('user.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video' => 'required|file|mimes:mp4,mov,avi|max:50000',
        ]);

        // معالجة رفع الفيديو
        $videoFile = $request->file('video');
        $videoName = time().'_'.Str::slug($videoFile->getClientOriginalName());
        $videoPath = 'uploads/videos/'.$videoName;

        // تأكد من وجود المجلد
        if (!File::exists(public_path('uploads/videos'))) {
            File::makeDirectory(public_path('uploads/videos'), 0775, true);
        }

        // نقل الملف
        $videoFile->move(public_path('uploads/videos'), $videoName);

        // إنشاء سجل الفيديو في قاعدة البيانات
        Video::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'path' => $videoPath,
            'approved' => auth()->user()->isAdmin(),
        ]);

        return redirect()->route('profile')->with('success', 'تم رفع الفيديو بنجاح');
    }
    
    
    
    public function VideoIndex(){
     // $videos = Video::where('user_id', auth()->id())->latest()->get();
      
      $videos = Video::with('user')->latest()->get();
      
      
      //كل طرق صحيح
      return view('videos.index', compact('videos'));
    
     // return view('videos.index', ['videos' => $videos ]);
    }
    
    
    public function show(Video $video){
  /**   $relatedVideos = Video::query()
    ->with(['user', 'tags', 'likes', 'comments']) // إضافة العلاقات اللازمة
    ->where('id', '!=', $video->id)
    ->where('approved', false)
    ->when($video->user_id, function ($query) use ($video) {
        $query->where('user_id', $video->user_id);
    })
    ->inRandomOrder()
    ->limit(4)
    ->get();
      ***/
    }
    
    
    
    
}
