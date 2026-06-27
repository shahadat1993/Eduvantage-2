<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class FooterLink extends Model {
    use HasFactory;
    protected $fillable = ['footer_section_id','label','url','open_new_tab','order','is_active'];
    protected $casts = ['is_active'=>'boolean','open_new_tab'=>'boolean'];
    public function section() { return $this->belongsTo(FooterSection::class,'footer_section_id'); }
}
