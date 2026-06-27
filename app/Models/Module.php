<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'title', 'description', 'order', 'duration_minutes', 'lessons_count', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function course()  { return $this->belongsTo(Course::class); }
    public function videos()  { return $this->hasMany(Video::class)->orderBy('order'); }

    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv($this->duration_minutes, 60);
        $mins  = $this->duration_minutes % 60;
        return $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m";
    }
}
