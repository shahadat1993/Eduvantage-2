<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'image', 'color',
        'parent_id', 'order', 'is_active', 'is_featured', 'courses_count',
    ];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function courses() { return $this->hasMany(Course::class); }
    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('uploads/categories/' . $this->image) : asset('assets/sneat/img/elements/1.jpg');
    }
}
