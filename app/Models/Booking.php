<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'course_session_id',
        'status',
        'booked_at',
        'cancelled_at',
    ];

    protected $casts = [
        'booked_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function participant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courseSession()
    {
        return $this->belongsTo(CourseSession::class);
    }
}
