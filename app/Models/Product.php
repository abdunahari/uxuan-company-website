<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'image',
        'status_ar',
        'status_en',
        'trade_type_ar',
        'trade_type_en',
        'quantity_ar',
        'quantity_en',
        'sort_order',
        'is_active',
        'product_code',
'features_ar',
'features_en',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}