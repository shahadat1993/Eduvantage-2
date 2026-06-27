<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id','course_id','title','description','video_type',
        'video_path','video_url','youtube_id','vimeo_id','thumbnail',
        'duration_seconds','order','is_preview','is_active','views_count','resources',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'is_active'  => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────
    public function module()   { return $this->belongsTo(Module::class); }
    public function course()   { return $this->belongsTo(Course::class); }
    public function progress() { return $this->hasMany(VideoProgress::class); }

    // ── Computed Attributes ───────────────────────────────────────
    public function getThumbnailUrlAttribute(): string
    {
        // YouTube auto-thumbnail
        if ($this->youtube_id) {
            return "https://img.youtube.com/vi/{$this->youtube_id}/mqdefault.jpg";
        }
        // Custom thumbnail
        if ($this->thumbnail) {
            return asset('uploads/thumbnails/' . $this->thumbnail);
        }
        // Default
        return asset('assets/sneat/img/elements/1.jpg');
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return match ($this->video_type) {
            'youtube'  => $this->youtube_id
                ? "https://www.youtube.com/embed/{$this->youtube_id}?rel=0&modestbranding=1"
                : null,
            'vimeo'    => $this->vimeo_id
                ? "https://player.vimeo.com/video/{$this->vimeo_id}?title=0&byline=0"
                : null,
            'upload'   => $this->video_path
                ? asset('uploads/videos/' . $this->video_path)
                : null,
            'external' => $this->video_url,
            default    => null,
        };
    }

    public function getIsUploadedAttribute(): bool
    {
        return $this->video_type === 'upload';
    }

    public function getFormattedDurationAttribute(): string
    {
        $total = (int) $this->duration_seconds;
        $h = intdiv($total, 3600);
        $m = intdiv($total % 3600, 60);
        $s = $total % 60;
        return $h > 0
            ? sprintf('%d:%02d:%02d', $h, $m, $s)
            : sprintf('%d:%02d', $m, $s);
    }

    // ── Static Helpers ─────────────────────────────────────────────
    public static function extractYoutubeId(string $url): ?string
    {
        preg_match(
            '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i',
            $url,
            $m
        );
        return $m[1] ?? null;
    }

    public static function extractVimeoId(string $url): ?string
    {
        preg_match('/vimeo\.com\/(?:video\/)?(\d+)/i', $url, $m);
        return $m[1] ?? null;
    }

    public function userProgress(int $userId)
    {
        return $this->progress()->where('user_id', $userId)->first();
    }
}
