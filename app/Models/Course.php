<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'user_id',
        'difficulty_id',
        'title',
        'description',
        'location',
        'max_participants',
        'price',
        'requirements',
        'image_url',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function difficulty()
    {
        return $this->belongsTo(Difficulty::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function sessions()
    {
        return $this->hasMany(CourseSession::class);
    }
}
