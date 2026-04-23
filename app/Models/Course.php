<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'content',
        'image',
        'level',
        'duration',
        'published_at',
        'author'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }
}
