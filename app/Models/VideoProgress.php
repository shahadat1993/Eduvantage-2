<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class VideoProgress extends Model {
    use HasFactory;
    protected $fillable = ['user_id','video_id','course_id','watched_seconds','completed','completed_at'];
    protected $casts = ['completed'=>'boolean','completed_at'=>'datetime'];
    public function user()  { return $this->belongsTo(User::class); }
    public function video() { return $this->belongsTo(Video::class); }
    public function course(){ return $this->belongsTo(Course::class); }
}
