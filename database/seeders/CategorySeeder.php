<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name_ar' => 'المواد الغذائية',
                'name_en' => 'Food Products',
                'slug' => 'food-products',
                'description_ar' => 'منتجات غذائية مناسبة للتوريد والتصدير والاستيراد بكميات تجارية.',
                'description_en' => 'Food products suitable for supply, export, and import in commercial quantities.',
                'image' => 'assets/images/categories/food.jpg',
                'icon_text' => 'FOOD',
                'sort_order' => 1,
            ],
            [
                'name_ar' => 'مواد البناء',
                'name_en' => 'Building Materials',
                'slug' => 'building-materials',
                'description_ar' => 'حلول ومواد بناء متنوعة للمشاريع والأسواق التجارية.',
                'description_en' => 'Various building materials and solutions for projects and commercial markets.',
                'image' => 'assets/images/categories/building.jpg',
                'icon_text' => 'BUILD',
                'sort_order' => 2,
            ],
            [
                'name_ar' => 'المنتجات الصناعية',
                'name_en' => 'Industrial Products',
                'slug' => 'industrial-products',
                'description_ar' => 'منتجات صناعية ومستلزمات تجارية حسب احتياج السوق.',
                'description_en' => 'Industrial products and commercial supplies based on market needs.',
                'image' => 'assets/images/categories/industrial.jpg',
                'icon_text' => 'INDUSTRY',
                'sort_order' => 3,
            ],
            [
                'name_ar' => 'المنتجات الزراعية',
                'name_en' => 'Agricultural Products',
                'slug' => 'agricultural-products',
                'description_ar' => 'منتجات زراعية للتجارة والتوريد والتصدير.',
                'description_en' => 'Agricultural products for trading, supply, and export.',
                'image' => 'assets/images/categories/agriculture.jpg',
                'icon_text' => 'AGRI',
                'sort_order' => 4,
            ],
            [
                'name_ar' => 'الملابس والمنسوجات',
                'name_en' => 'Clothing & Textiles',
                'slug' => 'clothing-textiles',
                'description_ar' => 'ملابس ومنسوجات مناسبة للأسواق التجارية المختلفة.',
                'description_en' => 'Clothing and textiles suitable for different commercial markets.',
                'image' => 'assets/images/categories/clothing.jpg',
                'icon_text' => 'TEXTILE',
                'sort_order' => 5,
            ],
            [
                'name_ar' => 'منتجات عامة',
                'name_en' => 'General Products',
                'slug' => 'general-products',
                'description_ar' => 'منتجات متنوعة حسب الطلب واحتياج العميل.',
                'description_en' => 'Various products based on customer request and needs.',
                'image' => 'assets/images/categories/general.jpg',
                'icon_text' => 'GENERAL',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}