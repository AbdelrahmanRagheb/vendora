<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'thumb_image', 'vendor_id', 'category_id', 'brand_id', 
        'qty', 'short_description', 'long_description', 'price', 
        'offer_price', 'offer_start_date', 'offer_end_date', 
        'is_approved', 'status'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }
}
