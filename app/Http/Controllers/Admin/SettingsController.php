<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $all = $request->except(['_token']);
        
        foreach ($all as $key => $value) {
            // Determine group based on key prefix or mapping
            $group = $this->determineGroup($key);
            Setting::set($key, $value, $group);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Settings updated successfully']);
        }

        return back()->with('success', 'Settings updated successfully');
    }

    public function reset()
    {
        Setting::truncate();
        // Here you could re-seed defaults if needed
        return response()->json(['success' => true, 'message' => 'Settings reset to defaults']);
    }

    protected function determineGroup($key)
    {
        if (str_contains($key, 'platform_')) return 'platform';
        if (str_contains($key, 'maintenance_')) return 'maintenance';
        if (str_contains($key, 'commission_')) return 'commission';
        if (str_contains($key, 'fee_')) return 'commission';
        if (str_contains($key, 'auth_')) return 'auth';
        if (str_contains($key, 'system_')) return 'system';
        if (str_contains($key, 'backup_')) return 'system';
        if (str_contains($key, 'cache_')) return 'system';
        
        return 'general';
    }
}
