<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Draft extends Model
{
    protected $fillable = [
        'user_id',
        'question',
        'answer',
        'job_title',
        'difficulty_level',
    ];


     public function user(){
        return $this->belongsTo(User::class);
    }
}
