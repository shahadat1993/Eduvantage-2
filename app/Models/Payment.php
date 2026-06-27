<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','course_id','transaction_id','payment_method','amount','currency','status','payment_data','stripe_payment_intent','ssl_val_id'];
    protected $casts    = ['payment_data'=>'array','amount'=>'decimal:2'];
    public function user()       { return $this->belongsTo(User::class); }
    public function course()     { return $this->belongsTo(Course::class); }
    public function enrollment() { return $this->hasOne(Enrollment::class); }
}
