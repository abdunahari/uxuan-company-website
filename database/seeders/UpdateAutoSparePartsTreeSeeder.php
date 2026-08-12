<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class UpdateAutoSparePartsTreeSeeder extends Seeder
{
    private int $order = 1;

    private array $brands = [
        ['تويوتا', 'Toyota'],
        ['هيونداي', 'Hyundai'],
        ['كيا', 'Kia'],
        ['هوندا', 'Honda'],
        ['نيسان', 'Nissan'],
        ['مازدا', 'Mazda'],
        ['فورد', 'Ford'],
        ['شيفروليه', 'Chevrolet'],
        ['مرسيدس-بنز', 'Mercedes-Benz'],
        ['بي إم دبليو', 'BMW'],
        ['أودي', 'Audi'],
        ['فولكس واجن', 'Volkswagen'],
        ['لكزس', 'Lexus'],
        ['إنفينيتي', 'Infiniti'],
        ['كاديلاك', 'Cadillac'],
        ['تسلا', 'Tesla'],
        ['بي واي دي', 'BYD'],
        ['بورش', 'Porsche'],
        ['فيراري', 'Ferrari'],
        ['لامبورغيني', 'Lamborghini'],
        ['رولز رويس', 'Rolls-Royce'],
        ['بنتلي', 'Bentley'],
    ];

    private function makeSlug(Category $parent, string $nameEn): string
    {
        return Str::slug($parent->slug . '-' . $nameEn);
    }

    private function cat(string $nameAr, string $nameEn, Category $parent): Category
    {
        return Category::updateOrCreate(
            ['slug' => $this->makeSlug($parent, $nameEn)],
            [
                'parent_id' => $parent->id,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'description_ar' => $nameAr,
                'description_en' => $nameEn,
                'icon_text' => Str::limit($nameEn, 10, ''),
                'sort_order' => $this->order++,
                'is_active' => true,
            ]
        );
    }

    public function run(): void
    {
        $autoSpareParts = Category::where('name_en', 'Auto Spare Parts')
            ->orWhere('name_ar', 'قطع غيار السيارات')
            ->first();

        if (!$autoSpareParts) {
            $automobiles = Category::where('name_en', 'Automobiles & Spare Parts')
                ->orWhere('name_ar', 'السيارات وقطع الغيار')
                ->firstOrFail();

            $autoSpareParts = Category::updateOrCreate(
                ['slug' => Str::slug($automobiles->slug . '-Auto Spare Parts')],
                [
                    'parent_id' => $automobiles->id,
                    'name_ar' => 'قطع غيار السيارات',
                    'name_en' => 'Auto Spare Parts',
                    'description_ar' => 'قطع غيار السيارات',
                    'description_en' => 'Auto Spare Parts',
                    'icon_text' => 'Auto Parts',
                    'sort_order' => 2,
                    'is_active' => true,
                ]
            );
        }

        $newBranches = [
            ['أجزاء الهيكل الخارجي وأجزاء الحوادث', 'Exterior Body & Collision'],
            ['أنظمة الإضاءة والمرايا', 'Lighting & Mirrors'],
            ['نظام التبريد والتكييف', 'Cooling & AC Systems'],
            ['الكهرباء، الإلكترونيات والحساسات', 'Electrical & Sensors'],
            ['أنظمة الفرامل والتحكم', 'Brake Systems'],
            ['نظام التعليق والتوجيه', 'Suspension & Steering'],
            ['أجزاء المحرك ونظام العادم', 'Engine & Exhaust'],
            ['نظام نقل الحركة والدفع', 'Drivetrain & Transmission'],
            ['العجلات، الإطارات والملحقات', 'Wheels & Tires'],
            ['الفلاتر والمستهلكات الدورية', 'Maintenance & Filters'],
        ];

        $newBranchSlugs = [];

        foreach ($newBranches as [$branchAr, $branchEn]) {
            $branch = $this->cat($branchAr, $branchEn, $autoSpareParts);
            $newBranchSlugs[] = $branch->slug;

            foreach ($this->brands as [$brandAr, $brandEn]) {
                $this->cat($brandAr, $brandEn, $branch);
            }
        }

        Category::where('parent_id', $autoSpareParts->id)
            ->whereNotIn('slug', $newBranchSlugs)
            ->update(['is_active' => false]);
    }
}