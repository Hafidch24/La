<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vid extends Model
{
  
    //
    protected $table = 'vid';
      
    protected $fillable = [
      'title',
       'path'
    ];
}
