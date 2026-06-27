<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model {
    use HasFactory;
    protected $fillable = ['title','subtitle','description','image','button_text','button_link','button_color','type','background_color','text_color','is_active','order'];
    protected $casts = ['is_active' => 'boolean'];
    public function getImageUrlAttribute(): string { return $this->image ? asset('uploads/banners/'.$this->image) : ''; }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('order'); }
    public function scopeOfType($q, string $type) { return $q->where('type', $type); }
}
