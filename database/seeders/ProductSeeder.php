<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $foodCategory = Category::where('slug', 'food-products')->first();

        if (!$foodCategory) {
            return;
        }

        $products = [
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'أرز',
                'name_en' => 'Rice',
                'slug' => 'rice',
                'description_ar' => 'منتج غذائي متاح للتوريد والاستيراد بكميات تجارية حسب الطلب.',
                'description_en' => 'Food product available for supply and import in commercial quantities upon request.',
                'image' => 'assets/images/products/rice.jpg',
                'sort_order' => 1,
            ],
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'زيوت غذائية',
                'name_en' => 'Food Oil',
                'slug' => 'food-oil',
                'description_ar' => 'زيوت غذائية مناسبة للتوزيع والتوريد التجاري للأسواق المختلفة.',
                'description_en' => 'Food oils suitable for distribution and commercial supply to different markets.',
                'image' => 'assets/images/products/oil.jpg',
                'sort_order' => 2,
            ],
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'سكر',
                'name_en' => 'Sugar',
                'slug' => 'sugar',
                'description_ar' => 'منتج أساسي للتوريد التجاري والاستخدام في الأسواق المحلية والخارجية.',
                'description_en' => 'Essential product for commercial supply and use in local and international markets.',
                'image' => 'assets/images/products/sugar.jpg',
                'sort_order' => 3,
            ],
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'دقيق',
                'name_en' => 'Flour',
                'slug' => 'flour',
                'description_ar' => 'دقيق متاح للتوريد بكميات تجارية حسب احتياج العميل.',
                'description_en' => 'Flour available for commercial supply according to client needs.',
                'image' => 'assets/images/products/flour.jpg',
                'sort_order' => 4,
            ],
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'بهارات',
                'name_en' => 'Spices',
                'slug' => 'spices',
                'description_ar' => 'بهارات ومنتجات غذائية مناسبة للتجارة والتوريد.',
                'description_en' => 'Spices and food products suitable for trading and supply.',
                'image' => 'assets/images/products/spices.jpg',
                'sort_order' => 5,
            ],
            [
                'category_id' => $foodCategory->id,
                'name_ar' => 'معلبات',
                'name_en' => 'Canned Food',
                'slug' => 'canned-food',
                'description_ar' => 'معلبات غذائية للتوزيع والتوريد التجاري.',
                'description_en' => 'Canned food products for distribution and commercial supply.',
                'image' => 'assets/images/products/canned.jpg',
                'sort_order' => 6,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}