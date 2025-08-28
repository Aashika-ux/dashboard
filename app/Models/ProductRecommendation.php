<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRecommendation extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'doctor_id', 'recommended_for'];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }
}
