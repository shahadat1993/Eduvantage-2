<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class FooterSection extends Model {
    use HasFactory;
    protected $fillable = ['title','order','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function links() { return $this->hasMany(FooterLink::class)->where('is_active',true)->orderBy('order'); }
    public function scopeActive($q) { return $q->where('is_active',true)->orderBy('order'); }
}
