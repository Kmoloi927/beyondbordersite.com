<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HomeMediaController extends Controller
{
    public static function slots(): array
    {
        return [
            'bb_home_dest_dubai' => [
                'group' => 'Discover Curated Destinations',
                'label' => 'Dubai Card Image',
                'default' => 'uploads/home/dest-dubai.jpg',
            ],
            'bb_home_dest_zanzibar' => [
                'group' => 'Discover Curated Destinations',
                'label' => 'Zanzibar Card Image',
                'default' => 'uploads/home/dest-zanzibar.jpg',
            ],
            'bb_home_dest_south_africa' => [
                'group' => 'Discover Curated Destinations',
                'label' => 'South Africa Card Image',
                'default' => 'uploads/home/dest-south-africa.jpg',
            ],
            'bb_home_dest_botswana' => [
                'group' => 'Discover Curated Destinations',
                'label' => 'Botswana Lodges Card Image',
                'default' => 'uploads/home/dest-botswana.jpg',
            ],
            'bb_home_pillar_leisure' => [
                'group' => 'Packages Designed Around Why You Travel',
                'label' => 'Leisure Travel Card Image',
                'default' => 'uploads/home/pillar-leisure.jpg',
            ],
            'bb_home_pillar_corporate' => [
                'group' => 'Packages Designed Around Why You Travel',
                'label' => 'Corporate Travel Card Image',
                'default' => 'uploads/home/pillar-corporate.jpg',
            ],
            'bb_home_pillar_investment' => [
                'group' => 'Packages Designed Around Why You Travel',
                'label' => 'Investment Travel Card Image',
                'default' => 'uploads/home/pillar-investment.jpg',
            ],
            'bb_home_pillar_sports' => [
                'group' => 'Packages Designed Around Why You Travel',
                'label' => 'Sports Travel Card Image',
                'default' => 'uploads/home/pillar-sports.jpg',
            ],
        ];
    }

    public static function resolveImage(string $key): string
    {
        $slots = self::slots();
        $default = $slots[$key]['default'] ?? 'uploads/home/dest-dubai.jpg';

        try {
            $val = DB::table('global_settings')->where('key', $key)->value('value');
            if ($val && File::exists(public_path($val))) {
                return $val;
            }
        } catch (\Throwable $e) {
            // Fall through to default
        }

        return $default;
    }

    public function index()
    {
        $slots = self::slots();
        foreach ($slots as $key => &$slot) {
            $slot['current'] = self::resolveImage($key);
        }
        unset($slot);

        return view('admin.home_media', compact('slots'));
    }

    public function update(Request $request)
    {
        $slots = self::slots();
        $rules = [];
        foreach (array_keys($slots) as $key) {
            $rules[$key] = ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'];
        }
        $request->validate($rules);

        $destDir = public_path('uploads/home');
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $updatedCount = 0;
        foreach (array_keys($slots) as $key) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $ext = strtolower($file->extension() ?: 'jpg');
                $filename = $key . '-' . Str::uuid() . '.' . $ext;
                $file->move($destDir, $filename);
                $relativePath = 'uploads/home/' . $filename;

                DB::table('global_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $relativePath, 'updated_at' => now()]
                );
                $updatedCount++;
            }
        }

        return redirect()->route('admin.home-card-media')->with([
            'message' => $updatedCount > 0 ? "Updated {$updatedCount} home page card image(s) successfully." : 'No new images were selected.',
            'alert-type' => $updatedCount > 0 ? 'success' : 'info',
        ]);
    }
}
