<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryTreeSeeder extends Seeder
{
    private int $order = 1;

    private function cat(string $nameAr, string $nameEn, ?Category $parent = null): Category
{
    $baseSlug = Str::slug($nameEn);

    if ($parent) {
        $slug = Str::slug($parent->name_en) . '-' . $baseSlug;
    } else {
        $slug = $baseSlug;
    }

    return Category::updateOrCreate(
        ['slug' => $slug],
        [
            'parent_id' => $parent?->id,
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
        /*
        |--------------------------------------------------------------------------
        | 1. Food & Beverages
        |--------------------------------------------------------------------------
        */
        $food = $this->cat('المواد الغذائية والمشروبات', 'Food & Beverages');

        $grains = $this->cat('الحبوب والبقوليات', 'Grains & Legumes', $food);
        $this->cat('الأرز', 'Rice', $grains);
        $this->cat('القمح', 'Wheat', $grains);
        $this->cat('الذرة', 'Corn', $grains);
        $this->cat('البقوليات', 'Legumes', $grains);

        $oils = $this->cat('الزيوت والدهون', 'Oils & Fats', $food);
        $this->cat('زيوت نباتية', 'Vegetable Oils', $oils);
        $this->cat('سمن ودهون', 'Ghee & Fats', $oils);

        $sugar = $this->cat('السكر والحلويات', 'Sugar & Confectionery', $food);
        $this->cat('السكر', 'Sugar', $sugar);
        $this->cat('حلويات', 'Confectionery', $sugar);

        $beverages = $this->cat('المشروبات', 'Beverages', $food);
        $this->cat('عصائر', 'Juices', $beverages);
        $this->cat('مياه معبأة', 'Bottled Water', $beverages);
        $this->cat('شاي وقهوة', 'Tea & Coffee', $beverages);

        $dairy = $this->cat('منتجات الألبان', 'Dairy Products', $food);
        $this->cat('حليب', 'Milk', $dairy);
        $this->cat('أجبان', 'Cheese', $dairy);

        $meat = $this->cat('اللحوم والدواجن والأسماك', 'Meat, Poultry & Seafood', $food);
        $this->cat('لحوم مجمدة', 'Frozen Meat', $meat);
        $this->cat('دواجن مجمدة', 'Frozen Poultry', $meat);
        $this->cat('أسماك مجمدة', 'Frozen Seafood', $meat);

        $fruits = $this->cat('الفواكه والخضروات', 'Fruits & Vegetables', $food);
        $this->cat('فواكه طازجة', 'Fresh Fruits', $fruits);
        $this->cat('خضروات طازجة', 'Fresh Vegetables', $fruits);
        $this->cat('فواكه وخضروات مجمدة', 'Frozen Fruits & Vegetables', $fruits);

        /*
        |--------------------------------------------------------------------------
        | 2. Building Materials & Construction
        |--------------------------------------------------------------------------
        */
        $building = $this->cat('مواد البناء والإنشاءات', 'Building Materials & Construction');

        $cement = $this->cat('الأسمنت ومواد الربط', 'Cement & Binding Materials', $building);
        $this->cat('أسمنت بورتلاند', 'Portland Cement', $cement);
        $this->cat('جص وجبس', 'Gypsum & Plaster', $cement);

        $steel = $this->cat('الحديد والصلب', 'Iron & Steel', $building);
        $this->cat('حديد التسليح', 'Reinforcing Steel Bars', $steel);
        $this->cat('ألواح الصلب', 'Steel Plates', $steel);
        $this->cat('مقاطع الصلب', 'Steel Sections', $steel);

        $wood = $this->cat('الخشب ومنتجاته', 'Wood & Wood Products', $building);
        $this->cat('أخشاب البناء', 'Construction Timber', $wood);
        $this->cat('ألواح خشبية', 'Plywood & MDF', $wood);

        $tiles = $this->cat('السيراميك والبلاط', 'Ceramics & Tiles', $building);
        $this->cat('بلاط الأرضيات', 'Floor Tiles', $tiles);
        $this->cat('بلاط الجدران', 'Wall Tiles', $tiles);

        $paints = $this->cat('الدهانات والمواد الكيميائية للبناء', 'Paints & Construction Chemicals', $building);
        $this->cat('دهانات داخلية وخارجية', 'Interior & Exterior Paints', $paints);
        $this->cat('مواد عزل', 'Insulation Materials', $paints);

        $sanitary = $this->cat('الأدوات الصحية', 'Sanitary Ware', $building);
        $this->cat('خلاطات المياه', 'Faucets', $sanitary);
        $this->cat('أحواض ومراحيض', 'Sinks & Toilets', $sanitary);

        /*
        |--------------------------------------------------------------------------
        | 3. Electronics & Appliances
        |--------------------------------------------------------------------------
        */
        $electronics = $this->cat('الإلكترونيات والأجهزة', 'Electronics & Appliances');

        $consumer = $this->cat('الإلكترونيات الاستهلاكية', 'Consumer Electronics', $electronics);
        $this->cat('هواتف ذكية وملحقاتها', 'Smartphones & Accessories', $consumer);
        $this->cat('أجهزة تلفزيون وشاشات', 'TVs & Displays', $consumer);
        $this->cat('أجهزة صوتية', 'Audio Devices', $consumer);

        $major = $this->cat('الأجهزة المنزلية الكبيرة', 'Major Home Appliances', $electronics);
        $this->cat('ثلاجات ومجمدات', 'Refrigerators & Freezers', $major);
        $this->cat('غسالات ومجففات', 'Washing Machines & Dryers', $major);
        $this->cat('أفران ومواقد', 'Ovens & Cooktops', $major);

        $small = $this->cat('الأجهزة المنزلية الصغيرة', 'Small Home Appliances', $electronics);
        $this->cat('أجهزة المطبخ', 'Kitchen Appliances', $small);
        $this->cat('أجهزة العناية الشخصية', 'Personal Care Appliances', $small);

        $computers = $this->cat('أجهزة الكمبيوتر والشبكات', 'Computers & Networking', $electronics);
        $this->cat('أجهزة كمبيوتر محمولة ومكتبية', 'Laptops & Desktops', $computers);
        $this->cat('مكونات الكمبيوتر', 'Computer Components', $computers);
        $this->cat('أجهزة الشبكات', 'Networking Devices', $computers);

        /*
        |--------------------------------------------------------------------------
        | 4. Machinery & Industrial Equipment
        |--------------------------------------------------------------------------
        */
        $machinery = $this->cat('الآلات والمعدات الصناعية', 'Machinery & Industrial Equipment');

        $manufacturing = $this->cat('آلات التصنيع', 'Manufacturing Machinery', $machinery);
        $this->cat('آلات تعبئة وتغليف', 'Packaging Machinery', $manufacturing);
        $this->cat('آلات تشكيل المعادن', 'Metal Forming Machinery', $manufacturing);
        $this->cat('آلات بلاستيك ومطاط', 'Plastic & Rubber Machinery', $manufacturing);

        $constructionEquipment = $this->cat('معدات البناء', 'Construction Equipment', $machinery);
        $this->cat('حفارات وجرافات', 'Excavators & Loaders', $constructionEquipment);
        $this->cat('رافعات', 'Cranes', $constructionEquipment);

        $agriEquipment = $this->cat('معدات زراعية', 'Agricultural Equipment', $machinery);
        $this->cat('جرارات', 'Tractors', $agriEquipment);
        $this->cat('آلات حصاد', 'Harvesting Machinery', $agriEquipment);

        $mining = $this->cat('معدات التعدين', 'Mining Equipment', $machinery);
        $this->cat('كسارات', 'Crushers', $mining);
        $this->cat('معدات حفر', 'Drilling Equipment', $mining);

        /*
        |--------------------------------------------------------------------------
        | 5. Textiles & Garments
        |--------------------------------------------------------------------------
        */
        $textiles = $this->cat('المنسوجات والملابس', 'Textiles & Garments');

        $fabrics = $this->cat('الأقمشة', 'Fabrics', $textiles);
        $this->cat('أقمشة قطنية', 'Cotton Fabrics', $fabrics);
        $this->cat('أقمشة صناعية', 'Synthetic Fabrics', $fabrics);

        $garments = $this->cat('الملابس الجاهزة', 'Ready-made Garments', $textiles);
        $this->cat('ملابس رجالية', 'Men’s Wear', $garments);
        $this->cat('ملابس نسائية', 'Women’s Wear', $garments);
        $this->cat('ملابس أطفال', 'Kids’ Wear', $garments);

        $accessories = $this->cat('الإكسسوارات', 'Accessories', $textiles);
        $this->cat('حقائب', 'Bags', $accessories);
        $this->cat('أحذية', 'Footwear', $accessories);

        /*
        |--------------------------------------------------------------------------
        | 6. Chemicals
        |--------------------------------------------------------------------------
        */
        $chemicals = $this->cat('الكيماويات', 'Chemicals');

        $industrialChem = $this->cat('الكيماويات الصناعية', 'Industrial Chemicals', $chemicals);
        $this->cat('أحماض وقواعد', 'Acids & Bases', $industrialChem);
        $this->cat('مذيبات', 'Solvents', $industrialChem);

        $agroChem = $this->cat('الكيماويات الزراعية', 'Agrochemicals', $chemicals);
        $this->cat('أسمدة', 'Fertilizers', $agroChem);
        $this->cat('مبيدات حشرية', 'Pesticides', $agroChem);

        $polymers = $this->cat('البوليمرات والبلاستيك', 'Polymers & Plastics', $chemicals);
        $this->cat('حبيبات بلاستيكية', 'Plastic Granules', $polymers);
        $this->cat('منتجات بلاستيكية', 'Plastic Products', $polymers);

        /*
        |--------------------------------------------------------------------------
        | 7. Renewable Energy
        |--------------------------------------------------------------------------
        */
        $energy = $this->cat('الطاقة المتجددة', 'Renewable Energy');

        $solar = $this->cat('الطاقة الشمسية', 'Solar Energy', $energy);
        $this->cat('ألواح شمسية', 'Solar Panels', $solar);
        $this->cat('أنظمة طاقة شمسية متكاملة', 'Integrated Solar Systems', $solar);

        $wind = $this->cat('طاقة الرياح', 'Wind Energy', $energy);
        $this->cat('توربينات الرياح', 'Wind Turbines', $wind);

        $storage = $this->cat('بطاريات تخزين الطاقة', 'Energy Storage Batteries', $energy);
        $this->cat('بطاريات ليثيوم أيون', 'Lithium-ion Batteries', $storage);

        /*
        |--------------------------------------------------------------------------
        | 8. Packaging & Printing
        |--------------------------------------------------------------------------
        */
        $packaging = $this->cat('التعبئة والتغليف', 'Packaging & Printing');

        $packMaterials = $this->cat('مواد التعبئة', 'Packaging Materials', $packaging);
        $this->cat('مواد بلاستيكية للتعبئة', 'Plastic Packaging Materials', $packMaterials);
        $this->cat('مواد ورقية وكرتونية', 'Paper & Cardboard Packaging', $packMaterials);

        $packMachinery = $this->cat('آلات التعبئة', 'Packaging Machinery', $packaging);
        $this->cat('آلات تعبئة السوائل', 'Liquid Filling Machines', $packMachinery);
        $this->cat('آلات تعبئة المواد الصلبة', 'Solid Filling Machines', $packMachinery);

        /*
        |--------------------------------------------------------------------------
        | 9. Furniture & Home Decor
        |--------------------------------------------------------------------------
        */
        $furniture = $this->cat('الأثاث والديكور', 'Furniture & Home Decor');

        $homeFurniture = $this->cat('أثاث منزلي', 'Home Furniture', $furniture);
        $this->cat('غرف نوم', 'Bedroom Furniture', $homeFurniture);
        $this->cat('غرف معيشة', 'Living Room Furniture', $homeFurniture);

        $officeFurniture = $this->cat('أثاث مكتبي', 'Office Furniture', $furniture);
        $this->cat('مكاتب وكراسي', 'Desks & Chairs', $officeFurniture);

        $homeDecor = $this->cat('ديكور منزلي', 'Home Decor', $furniture);
        $this->cat('إضاءة', 'Lighting', $homeDecor);
        $this->cat('سجاد ومفروشات', 'Carpets & Rugs', $homeDecor);

        /*
        |--------------------------------------------------------------------------
        | 10. Healthcare & Medical Supplies
        |--------------------------------------------------------------------------
        */
        $medical = $this->cat('الرعاية الصحية والمستلزمات الطبية', 'Healthcare & Medical Supplies');

        $disposables = $this->cat('المستلزمات الطبية', 'Medical Disposables', $medical);
        $this->cat('كمامات وقفازات', 'Masks & Gloves', $disposables);
        $this->cat('محاقن وأنابيب', 'Syringes & Tubes', $disposables);

        $medicalDevices = $this->cat('الأجهزة الطبية', 'Medical Devices', $medical);
        $this->cat('أجهزة تشخيص', 'Diagnostic Devices', $medicalDevices);
        $this->cat('أجهزة علاج طبيعي', 'Physiotherapy Equipment', $medicalDevices);

        $pharma = $this->cat('الأدوية والمكملات', 'Pharmaceuticals & Supplements', $medical);
        $this->cat('أدوية عامة', 'General Medicines', $pharma);
        $this->cat('مكملات غذائية', 'Dietary Supplements', $pharma);

        /*
        |--------------------------------------------------------------------------
        | 11. Automobiles & Spare Parts
        |--------------------------------------------------------------------------
        */
        $auto = $this->cat('السيارات وقطع الغيار', 'Automobiles & Spare Parts');

        $vehicles = $this->cat('سيارات', 'Vehicles', $auto);
        $this->cat('سيارات ركاب', 'Passenger Cars', $vehicles);
        $this->cat('شاحنات وحافلات', 'Trucks & Buses', $vehicles);

        $autoParts = $this->cat('قطع غيار السيارات', 'Auto Spare Parts', $auto);
        $this->cat('قطع غيار المحركات', 'Engine Parts', $autoParts);
        $this->cat('قطع غيار الفرامل', 'Brake Parts', $autoParts);

        /*
        |--------------------------------------------------------------------------
        | 12. Tools & Hardware
        |--------------------------------------------------------------------------
        */
        $tools = $this->cat('الأدوات والمعدات اليدوية', 'Tools & Hardware');

        $handTools = $this->cat('أدوات يدوية', 'Hand Tools', $tools);
        $this->cat('مفكات', 'Screwdrivers', $handTools);
        $this->cat('كماشات', 'Pliers', $handTools);

        $powerTools = $this->cat('أدوات كهربائية', 'Power Tools', $tools);
        $this->cat('مثاقب', 'Drills', $powerTools);
        $this->cat('مناشير كهربائية', 'Electric Saws', $powerTools);

        /*
        |--------------------------------------------------------------------------
        | 13. Sports & Recreation
        |--------------------------------------------------------------------------
        */
        $sports = $this->cat('الرياضة والترفيه', 'Sports & Recreation');

        $sportsEquipment = $this->cat('معدات رياضية', 'Sports Equipment', $sports);
        $this->cat('معدات لياقة بدنية', 'Fitness Equipment', $sportsEquipment);
        $this->cat('معدات رياضات جماعية', 'Team Sports Equipment', $sportsEquipment);

        $toys = $this->cat('ألعاب وهوايات', 'Toys & Hobbies', $sports);
        $this->cat('ألعاب أطفال', 'Kids’ Toys', $toys);
        $this->cat('ألعاب تعليمية', 'Educational Toys', $toys);

        /*
        |--------------------------------------------------------------------------
        | 14. Jewelry & Watches
        |--------------------------------------------------------------------------
        */
        $jewelry = $this->cat('المجوهرات والساعات', 'Jewelry & Watches');

        $jewelryMain = $this->cat('مجوهرات', 'Jewelry', $jewelry);
        $this->cat('خواتم', 'Rings', $jewelryMain);
        $this->cat('قلائد', 'Necklaces', $jewelryMain);

        $watches = $this->cat('ساعات', 'Watches', $jewelry);
        $this->cat('ساعات يد', 'Wristwatches', $watches);
        $this->cat('ساعات حائط', 'Wall Clocks', $watches);

        /*
        |--------------------------------------------------------------------------
        | 15. Cosmetics & Personal Care
        |--------------------------------------------------------------------------
        */
        $cosmetics = $this->cat('مستحضرات التجميل والعناية الشخصية', 'Cosmetics & Personal Care');

        $makeup = $this->cat('مستحضرات تجميل', 'Cosmetics', $cosmetics);
        $this->cat('مكياج', 'Makeup', $makeup);
        $this->cat('عطور', 'Perfumes', $makeup);

        $skincare = $this->cat('منتجات العناية بالبشرة', 'Skincare Products', $cosmetics);
        $this->cat('كريمات ومرطبات', 'Creams & Moisturizers', $skincare);
        $this->cat('منظفات بشرة', 'Cleansers', $skincare);

        /*
        |--------------------------------------------------------------------------
        | 16. Agricultural Products
        |--------------------------------------------------------------------------
        */
        $agri = $this->cat('المنتجات الزراعية', 'Agricultural Products');

        $crops = $this->cat('محاصيل زراعية', 'Crops', $agri);
        $this->cat('فواكه', 'Fruits', $crops);
        $this->cat('خضروات', 'Vegetables', $crops);
        $this->cat('بن', 'Coffee Beans', $crops);

        $seeds = $this->cat('بذور وشتلات', 'Seeds & Seedlings', $agri);
        $this->cat('بذور خضروات', 'Vegetable Seeds', $seeds);
        $this->cat('شتلات فواكه', 'Fruit Seedlings', $seeds);

        /*
        |--------------------------------------------------------------------------
        | 17. Natural Resources & Minerals
        |--------------------------------------------------------------------------
        */
        $resources = $this->cat('الموارد الطبيعية والمعادن', 'Natural Resources & Minerals');

        $rawMinerals = $this->cat('معادن خام', 'Raw Minerals', $resources);
        $this->cat('خام الحديد', 'Iron Ore', $rawMinerals);
        $this->cat('نحاس', 'Copper', $rawMinerals);

        $precious = $this->cat('أحجار كريمة', 'Precious Stones', $resources);
        $this->cat('ياقوت', 'Rubies', $precious);
        $this->cat('زمرد', 'Emeralds', $precious);

        /*
        |--------------------------------------------------------------------------
        | 18. Logistics & Shipping
        |--------------------------------------------------------------------------
        */
        $logistics = $this->cat('الخدمات اللوجستية والشحن', 'Logistics & Shipping');

        $sea = $this->cat('الشحن البحري', 'Sea Freight', $logistics);
        $this->cat('شحن حاويات كاملة', 'FCL', $sea);
        $this->cat('شحن جزئي', 'LCL', $sea);

        $air = $this->cat('الشحن الجوي', 'Air Freight', $logistics);
        $this->cat('شحن سريع', 'Express Air Cargo', $air);
        $this->cat('شحن اقتصادي', 'Economy Air Cargo', $air);

        $customs = $this->cat('التخليص الجمركي', 'Customs Clearance', $logistics);
        $this->cat('تخليص استيراد', 'Import Clearance', $customs);
        $this->cat('تخليص تصدير', 'Export Clearance', $customs);

        /*
        |--------------------------------------------------------------------------
        | 19. Petroleum & Gas Products
        |--------------------------------------------------------------------------
        */
        $petroleum = $this->cat('المنتجات البترولية والغاز', 'Petroleum & Gas Products');

        $fuel = $this->cat('زيوت الوقود', 'Fuel Oils', $petroleum);
        $this->cat('ديزل', 'Diesel', $fuel);
        $this->cat('بنزين', 'Gasoline', $fuel);

        $lpg = $this->cat('غاز البترول المسال', 'LPG', $petroleum);
        $this->cat('غاز الطهي', 'Cooking Gas', $lpg);

        /*
        |--------------------------------------------------------------------------
        | 20. Paper Products & Stationery
        |--------------------------------------------------------------------------
        */
        $paper = $this->cat('المنتجات الورقية والقرطاسية', 'Paper Products & Stationery');

        $paperMain = $this->cat('ورق', 'Paper', $paper);
        $this->cat('ورق طباعة', 'Printing Paper', $paperMain);
        $this->cat('ورق تغليف', 'Packaging Paper', $paperMain);

        $stationery = $this->cat('قرطاسية', 'Stationery', $paper);
        $this->cat('أقلام', 'Pens', $stationery);
        $this->cat('دفاتر', 'Notebooks', $stationery);

        /*
        |--------------------------------------------------------------------------
        | 21. Security Devices & Surveillance Systems
        |--------------------------------------------------------------------------
        */
        $security = $this->cat('الأجهزة الأمنية وأنظمة المراقبة', 'Security Devices & Surveillance Systems');

        $cameras = $this->cat('كاميرات مراقبة', 'Surveillance Cameras', $security);
        $this->cat('كاميرات IP', 'IP Cameras', $cameras);
        $this->cat('كاميرات CCTV', 'CCTV Cameras', $cameras);

        $alarm = $this->cat('أنظمة إنذار', 'Alarm Systems', $security);
        $this->cat('أنظمة إنذار ضد السرقة', 'Burglar Alarm Systems', $alarm);
        $this->cat('أنظمة إنذار الحريق', 'Fire Alarm Systems', $alarm);

        /*
        |--------------------------------------------------------------------------
        | 22. Raw Materials & Industrial Components
        |--------------------------------------------------------------------------
        */
        $raw = $this->cat('المواد الخام والمكونات الصناعية', 'Raw Materials & Industrial Components');

        $nonFerrous = $this->cat('معادن غير حديدية', 'Non-Ferrous Metals', $raw);
        $this->cat('ألومنيوم', 'Aluminum', $nonFerrous);
        $this->cat('نحاس', 'Copper Raw Materials', $nonFerrous);

        $rawPlastic = $this->cat('مواد بلاستيكية خام', 'Raw Plastic Materials', $raw);
        $this->cat('بولي إيثيلين', 'Polyethylene', $rawPlastic);
        $this->cat('بولي بروبيلين', 'Polypropylene', $rawPlastic);

        $electronicComponents = $this->cat('مكونات إلكترونية', 'Electronic Components', $raw);
        $this->cat('دوائر متكاملة', 'Integrated Circuits', $electronicComponents);
        $this->cat('مكثفات ومقاومات', 'Capacitors & Resistors', $electronicComponents);
    }
}