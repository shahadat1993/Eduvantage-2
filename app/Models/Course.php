<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'thumbnail', 'preview_video',
        'category_id', 'instructor_id', 'price', 'discount_price', 'level', 'language',
        'status', 'is_free', 'is_featured', 'certificate', 'requirements', 'what_you_learn',
        'tags', 'duration_minutes', 'total_lectures', 'enrolled_count', 'rating', 'reviews_count',
    ];

    protected $casts = [
        'requirements'   => 'array',
        'what_you_learn' => 'array',
        'tags'           => 'array',
        'is_free'        => 'boolean',
        'is_featured'    => 'boolean',
        'certificate'    => 'boolean',
        'price'          => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    // Relationships
    public function category()     { return $this->belongsTo(Category::class); }
    public function instructor()   { return $this->belongsTo(User::class, 'instructor_id'); }
    public function modules()      { return $this->hasMany(Module::class)->orderBy('order'); }
    public function videos()       { return $this->hasMany(Video::class); }
    public function enrollments()  { return $this->hasMany(Enrollment::class); }
    public function reviews()      { return $this->hasMany(Review::class)->where('is_approved', true); }
    public function wishlists()    { return $this->hasMany(Wishlist::class); }
    public function payments()     { return $this->hasMany(Payment::class); }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['status', 'progress_percent'])->withTimestamps();
    }

    // Computed Attributes
    public function getThumbnailUrlAttribute(): string
    {
        return $this->thumbnail
            ? asset('uploads/thumbnails/' . $this->thumbnail)
            : asset('assets/sneat/img/elements/12.jpg');
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->is_free) return 0;
        return $this->discount_price ?? $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->discount_price || $this->price <= 0) return 0;
        return round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv($this->duration_minutes, 60);
        $mins = $this->duration_minutes % 60;
        return $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m";
    }

    // Scopes
    public function scopePublished($q)    { return $q->where('status', 'published'); }
    public function scopeFeatured($q)     { return $q->where('is_featured', true); }
    public function scopeFree($q)         { return $q->where('is_free', true); }
    public function scopeByCategory($q, $catId) { return $q->where('category_id', $catId); }
    public function scopeSearch($q, $term)
    {
        return $q->where(function ($query) use ($term) {
            $query->where('title', 'like', "%{$term}%")
                  ->orWhere('short_description', 'like', "%{$term}%")
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$term}%"))
                  ->orWhereHas('instructor', fn($c) => $c->where('name', 'like', "%{$term}%"));
        });
    }
}
