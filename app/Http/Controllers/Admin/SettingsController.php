<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Uploads;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'settingGroups' => SiteSetting::orderBy('group')->get()->groupBy('group'),
        ]);
    }

    /**
     * Branding images, each editable from Site Settings.
     *
     * logo_inverse is the white lockup used wherever the background is dark —
     * the sticky header and anywhere else the standard logo's black wordmark
     * would disappear.
     */
    protected const IMAGE_KEYS = ['logo', 'logo_inverse', 'footer_logo', 'favicon'];

    public function update(Request $request)
    {
        $request->validate([
            'logo'         => Uploads::imageRules(2048),
            'logo_inverse' => Uploads::imageRules(2048),
            'footer_logo'  => Uploads::imageRules(2048),
            'favicon'      => Uploads::imageRules(512),
        ]);

        $values = $request->input('settings', []);
        foreach ($values as $key => $value) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        foreach (self::IMAGE_KEYS as $imageKey) {
            if ($request->hasFile($imageKey)) {
                // Logos are small and usually need their alpha, so cap the edge
                // low and let storeOptimisedImage keep PNG when transparent.
                $path = Uploads::storeOptimisedImage($request->file($imageKey), 'uploads/branding', 800);
                SiteSetting::setValue($imageKey, $path, 'branding', 'image');
            }
        }

        SiteSetting::query()->first(); // touch
        \Illuminate\Support\Facades\Cache::forget(SiteSetting::CACHE_KEY);

        return back()->with('success', 'Settings updated successfully.');
    }
}
