<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $groups = collect(Setting::schema())->groupBy('group', preserveKeys: true);

        return view('admin.settings', compact('groups'));
    }

    public function update(Request $request): RedirectResponse
    {
        $schema = Setting::schema();
        $rules = [];
        foreach ($schema as $key => $def) {
            $rules[$key] = match ($def['type']) {
                'image' => 'nullable|image|max:10240',
                'textarea' => 'nullable|string|max:2000',
                'select' => 'nullable|in:'.implode(',', array_keys($def['options'])),
                default => 'nullable|string|max:300',
            };
        }
        $request->validate($rules);

        foreach ($schema as $key => $def) {
            if ($def['type'] === 'image') {
                $old = Setting::values()[$key] ?? null;
                if ($request->boolean("remove_$key") && $old) {
                    Storage::disk('public')->delete($old);
                    Setting::put($key, null);
                }
                if ($request->hasFile($key)) {
                    if ($old) {
                        Storage::disk('public')->delete($old);
                    }
                    Setting::put($key, $request->file($key)->store('site', 'public'));
                }

                continue;
            }
            Setting::put($key, $request->input($key));
        }

        return back()->with('status', 'Site texts saved.');
    }
}
