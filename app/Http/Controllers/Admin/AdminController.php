<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === 'uxuan_admin' && $request->password === 'uxuan@1234') {
            session(['admin_logged_in' => true]);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'بيانات الدخول غير صحيحة');
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $categoriesCount = Category::count();
        $productsCount = Product::count();
        $messagesCount = ContactMessage::count();
        $settingsCount = Setting::count();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'categoriesCount',
            'productsCount',
            'messagesCount',
            'settingsCount',
            'unreadMessagesCount'
        ));
    }

    public function logout()
    {
        session()->forget('admin_logged_in');

        return redirect()->route('admin.login');
    }

    public function messages()
{
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }

    $messages = ContactMessage::latest()->get();

    return view('admin.messages.index', compact('messages'));
}

public function showMessage($id)
{
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }

    $message = ContactMessage::findOrFail($id);

    $message->update([
        'is_read' => true,
    ]);

    return view('admin.messages.show', compact('message'));
}

public function deleteMessage($id)
{
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }

    $message = ContactMessage::findOrFail($id);
    $message->delete();

    return redirect()->route('admin.messages')->with('success', 'تم حذف الرسالة بنجاح');
}
}