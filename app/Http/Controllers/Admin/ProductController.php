<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function checkAdmin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    private function uploadProductImage(Request $request, ?string $oldImage = null): ?string
    {
        $imagePath = $oldImage;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = time() . '_' . uniqid() . '_' . Str::slug($request->name_en) . '.' . $image->getClientOriginalExtension();

            $uploadPath = base_path('../public_html/assets/images/products');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $image->move($uploadPath, $imageName);

            $imagePath = 'assets/images/products/' . $imageName;
        }

        return $imagePath;
    }

    private function uniqueProductSlug(string $nameEn, ?string $productCode = null, ?int $ignoreId = null): string
    {
        $base = Str::slug($nameEn);

        if (!$base) {
            $base = 'product';
        }

        if ($productCode) {
            $codeSlug = Str::slug($productCode);

            if ($codeSlug) {
                $base .= '-' . $codeSlug;
            }
        }

        $slug = $base;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function categoryTree()
    {
        return Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['childrenRecursive' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();
    }

    private function categoryOptions()
    {
        $categories = $this->categoryTree();

        $options = collect();

        $walk = function ($items, $level = 0) use (&$walk, &$options) {
            foreach ($items as $item) {
                $options->push([
                    'id' => $item->id,
                    'name_ar' => str_repeat('— ', $level) . $item->name_ar,
                    'name_en' => str_repeat('— ', $level) . $item->name_en,
                ]);

                if ($item->childrenRecursive && $item->childrenRecursive->count()) {
                    $walk($item->childrenRecursive, $level + 1);
                }
            }
        };

        $walk($categories);

        return $options;
    }

    public function index()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $products = Product::with('category')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $categoryTree = $this->categoryTree();

        return view('admin.products.create', compact('categoryTree'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'product_code' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'features_ar' => 'nullable|string',
            'features_en' => 'nullable|string',
            'status_ar' => 'nullable|string|max:255',
            'status_en' => 'nullable|string|max:255',
            'trade_type_ar' => 'nullable|string|max:255',
            'trade_type_en' => 'nullable|string|max:255',
            'quantity_ar' => 'nullable|string|max:255',
            'quantity_en' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $imagePath = $this->uploadProductImage($request);

        Product::create([
            'category_id' => $request->category_id,
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'slug' => $this->uniqueProductSlug($request->name_en, $request->product_code),
            'product_code' => $request->product_code,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'features_ar' => $request->features_ar,
            'features_en' => $request->features_en,
            'image' => $imagePath,
            'status_ar' => $request->status_ar ?? 'متاح',
            'status_en' => $request->status_en ?? 'Available',
            'trade_type_ar' => $request->trade_type_ar ?? 'استيراد / تصدير / توريد',
            'trade_type_en' => $request->trade_type_en ?? 'Import / Export / Supply',
            'quantity_ar' => $request->quantity_ar ?? 'حسب الطلب',
            'quantity_en' => $request->quantity_en ?? 'Upon Request',
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.products')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $product = Product::with('category.parent.parent.parent')->findOrFail($id);

        $categories = $this->categoryOptions();
        $categoryTree = $this->categoryTree();

        $currentCategory = $product->category;

        $currentMainId = null;
        $currentSubId = null;
        $currentLeafId = null;
        $currentBrandId = null;

        if ($currentCategory) {
            if (
                $currentCategory->parent &&
                $currentCategory->parent->parent &&
                $currentCategory->parent->parent->parent
            ) {
                // المستوى الرابع: الماركة
                $currentMainId = $currentCategory->parent->parent->parent->id;
                $currentSubId = $currentCategory->parent->parent->id;
                $currentLeafId = $currentCategory->parent->id;
                $currentBrandId = $currentCategory->id;
            } elseif ($currentCategory->parent && $currentCategory->parent->parent) {
                // المستوى الثالث: فرع الفرع
                $currentMainId = $currentCategory->parent->parent->id;
                $currentSubId = $currentCategory->parent->id;
                $currentLeafId = $currentCategory->id;
                $currentBrandId = null;
            } elseif ($currentCategory->parent) {
                // المستوى الثاني: الفرع
                $currentMainId = $currentCategory->parent->id;
                $currentSubId = $currentCategory->id;
                $currentLeafId = null;
                $currentBrandId = null;
            } else {
                // المستوى الأول: القسم الرئيسي
                $currentMainId = $currentCategory->id;
                $currentSubId = null;
                $currentLeafId = null;
                $currentBrandId = null;
            }
        }

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'categoryTree',
            'currentMainId',
            'currentSubId',
            'currentLeafId',
            'currentBrandId'
        ));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'product_code' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'features_ar' => 'nullable|string',
            'features_en' => 'nullable|string',
            'status_ar' => 'nullable|string|max:255',
            'status_en' => 'nullable|string|max:255',
            'trade_type_ar' => 'nullable|string|max:255',
            'trade_type_en' => 'nullable|string|max:255',
            'quantity_ar' => 'nullable|string|max:255',
            'quantity_en' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $imagePath = $this->uploadProductImage($request, $product->image);

        $product->update([
            'category_id' => $request->category_id,
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'slug' => $this->uniqueProductSlug($request->name_en, $request->product_code, $product->id),
            'product_code' => $request->product_code,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'features_ar' => $request->features_ar,
            'features_en' => $request->features_en,
            'image' => $imagePath,
            'status_ar' => $request->status_ar ?? 'متاح',
            'status_en' => $request->status_en ?? 'Available',
            'trade_type_ar' => $request->trade_type_ar ?? 'استيراد / تصدير / توريد',
            'trade_type_en' => $request->trade_type_en ?? 'Import / Export / Supply',
            'quantity_ar' => $request->quantity_ar ?? 'حسب الطلب',
            'quantity_en' => $request->quantity_en ?? 'Upon Request',
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.products')->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'تم حذف المنتج بنجاح');
    }
}