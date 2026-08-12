<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class FrontendController extends Controller
{
    private function settings()
    {
        return Setting::where('is_active', true)
            ->pluck('value', 'key')
            ->toArray();
    }

    private function getCategoryTreeIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->childrenRecursive as $child) {
            $ids = array_merge($ids, $this->getCategoryTreeIds($child));
        }

        return $ids;
    }

    public function home()
    {
        $settings = $this->settings();

        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        return view('frontend.home', compact('settings', 'categories', 'products'));
    }

    public function about()
    {
        $settings = $this->settings();

        return view('frontend.about', compact('settings'));
    }

    public function services()
    {
        $settings = $this->settings();

        return view('frontend.services', compact('settings'));
    }

    public function categories()
    {
        $settings = $this->settings();

        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['childrenRecursive' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('frontend.categories', compact('settings', 'categories'));
    }

    public function categoryDetails($slug)
    {
        $settings = $this->settings();

        $category = Category::with([
                'childrenRecursive' => function ($query) {
                    $query->where('is_active', true)->orderBy('sort_order');
                },
                'products' => function ($query) {
                    $query->where('is_active', true)->orderBy('sort_order');
                }
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $subCategories = $category->childrenRecursive;

        $categoryIds = $this->getCategoryTreeIds($category);

        $products = Product::with('category')
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.category-details', compact(
            'settings',
            'category',
            'subCategories',
            'products'
        ));
    }

    public function productDetails($slug)
    {
        $settings = $this->settings();

        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('frontend.product-details', compact('settings', 'product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $settings = $this->settings();

        $query = trim($request->get('q'));
        $type = $request->get('type', 'all');

        $products = collect();
        $categories = collect();

        if ($query) {
            if ($type === 'all' || $type === 'products') {
                $products = Product::with('category')
                    ->where('is_active', true)
                    ->where(function ($q) use ($query) {
                        $q->where('name_ar', 'LIKE', "%{$query}%")
                            ->orWhere('name_en', 'LIKE', "%{$query}%")
                            ->orWhere('description_ar', 'LIKE', "%{$query}%")
                            ->orWhere('description_en', 'LIKE', "%{$query}%")
                            ->orWhere('product_code', 'LIKE', "%{$query}%");
                    })
                    ->orderBy('sort_order')
                    ->get();
            }

            if ($type === 'all' || $type === 'categories') {
                $categories = Category::with('parent.parent')
                    ->where('is_active', true)
                    ->where(function ($q) use ($query) {
                        $q->where('name_ar', 'LIKE', "%{$query}%")
                            ->orWhere('name_en', 'LIKE', "%{$query}%")
                            ->orWhere('description_ar', 'LIKE', "%{$query}%")
                            ->orWhere('description_en', 'LIKE', "%{$query}%")
                            ->orWhere('icon_text', 'LIKE', "%{$query}%");
                    })
                    ->orderBy('sort_order')
                    ->get();
            }
        }

        return view('frontend.search', compact('settings', 'query', 'type', 'products', 'categories'));
    }

    public function searchSuggestions(Request $request)
    {
        $query = trim($request->get('q'));
        $type = $request->get('type', 'all');

        if (!$query) {
            return response()->json([]);
        }

        $categories = collect();
        $products = collect();

        if ($type === 'all' || $type === 'categories') {
            $categories = Category::with('parent.parent')
                ->where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name_ar', 'LIKE', "{$query}%")
                        ->orWhere('name_en', 'LIKE', "{$query}%")
                        ->orWhere('name_ar', 'LIKE', "%{$query}%")
                        ->orWhere('name_en', 'LIKE', "%{$query}%")
                        ->orWhere('description_ar', 'LIKE', "%{$query}%")
                        ->orWhere('description_en', 'LIKE', "%{$query}%")
                        ->orWhere('icon_text', 'LIKE', "%{$query}%");
                })
                ->orderBy('sort_order')
                ->take(8)
                ->get()
                ->map(function ($category) {
                    $level = $category->level();

                    if ($level === 0) {
                        $subtitleAr = 'قسم رئيسي';
                        $subtitleEn = 'Main Category';
                    } elseif ($level === 1) {
                        $subtitleAr = 'فرع';
                        $subtitleEn = 'Subcategory';
                    } else {
                        $subtitleAr = 'فرع نهائي';
                        $subtitleEn = 'Leaf Category';
                    }

                    return [
                        'type' => 'category',
                        'title_ar' => $category->name_ar,
                        'title_en' => $category->name_en,
                        'subtitle_ar' => $subtitleAr . ' - ' . $category->fullPathAr(),
                        'subtitle_en' => $subtitleEn . ' - ' . $category->fullPathEn(),
                        'url' => route('category.details', $category->slug),
                    ];
                });
        }

        if ($type === 'all' || $type === 'products') {
            $products = Product::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name_ar', 'LIKE', "{$query}%")
                        ->orWhere('name_en', 'LIKE', "{$query}%")
                        ->orWhere('name_ar', 'LIKE', "%{$query}%")
                        ->orWhere('name_en', 'LIKE', "%{$query}%")
                        ->orWhere('description_ar', 'LIKE', "%{$query}%")
                        ->orWhere('description_en', 'LIKE', "%{$query}%")
                        ->orWhere('product_code', 'LIKE', "%{$query}%");
                })
                ->orderBy('sort_order')
                ->take(8)
                ->get()
                ->map(function ($product) {
                    return [
                        'type' => 'product',
                        'title_ar' => $product->name_ar,
                        'title_en' => $product->name_en,
                        'subtitle_ar' => $product->product_code ?? 'منتج',
                        'subtitle_en' => $product->product_code ?? 'Product',
                        'url' => route('product.details', $product->slug),
                    ];
                });
        }

        return response()->json(
            $categories->merge($products)->values()
        );
    }

    public function contact()
    {
        $settings = $this->settings();

        return view('frontend.contact', compact('settings'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return back()->with('success', 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.');
    }
}