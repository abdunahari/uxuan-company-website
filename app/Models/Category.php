<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'image',
        'icon_text',
        'sort_order',
        'is_active',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function fullPathAr(): string
    {
        $names = [];
        $category = $this;

        while ($category) {
            array_unshift($names, $category->name_ar);
            $category = $category->parent;
        }

        return implode(' / ', $names);
    }

    public function fullPathEn(): string
    {
        $names = [];
        $category = $this;

        while ($category) {
            array_unshift($names, $category->name_en);
            $category = $category->parent;
        }

        return implode(' / ', $names);
    }

    public function level(): int
    {
        $level = 0;
        $category = $this->parent;

        while ($category) {
            $level++;
            $category = $category->parent;
        }

        return $level;
    }
}