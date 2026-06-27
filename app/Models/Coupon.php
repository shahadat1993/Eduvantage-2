<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Coupon extends Model {
    use HasFactory;
    protected $fillable = ['code','type','value','min_order','max_uses','used_count','expires_at','is_active'];
    protected $casts = ['is_active'=>'boolean','expires_at'=>'datetime','value'=>'decimal:2'];
    public function isValid(float $amount): bool {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->max_uses && $this->used_count >= $this->max_uses) return false;
        return $amount >= $this->min_order;
    }
    public function calculateDiscount(float $amount): float {
        return $this->type==='percentage' ? round($amount*($this->value/100),2) : min($this->value,$amount);
    }
}
