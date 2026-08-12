<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    private function checkAdmin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $settings = Setting::orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $allSettings = Setting::all();

        foreach ($allSettings as $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile($setting->key)) {
                    $file = $request->file($setting->key);

                    $fileName = time() . '_' . Str::slug($setting->key) . '.' . $file->extension();

                    $file->move(public_path('assets/images'), $fileName);

                    $setting->update([
                        'value' => 'assets/images/' . $fileName,
                    ]);
                }
            } else {
                if ($request->has($setting->key)) {
                    $setting->update([
                        'value' => $request->input($setting->key),
                    ]);
                }
            }
        }

        return redirect()->route('admin.settings')->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}