<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'completed',
        'quiz_score',
        'last_accessed_at',
        'time_spent'
    ];

    protected $casts = [
        'completed' => 'boolean',
        'last_accessed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}