<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Task extends Model implements HasMedia
{
    protected $guarded = [];
    use SoftDeletes, HasFactory, InteractsWithMedia;

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function project(){
        return $this->belongsTo(Project::class);
    }


    // scope
    public function scopeTest($q){
        return $q->where('status','open');
    }




//    public function casts(): array
//    {
//        return [
//            'status' => TaskStatus::class,
//            'deadline' => 'datetime',
//        ];
//    }
}
