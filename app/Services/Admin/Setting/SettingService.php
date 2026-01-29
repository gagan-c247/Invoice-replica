<?php

namespace App\Services\Admin\Setting;

use App\Models\FontFamily;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;


class SettingService
{
    /**
     * Updates the settings with the given data
     *
     * @param array $data The data to update the settings with
     *
     * @throws Exception If an error occurs while updating the settings
     *
     * @return void
     */
    public function updateSetting($data)
    {
        foreach ($data as $key => $value) {
            if (in_array($key, ['favicon', 'logo']) && $value instanceof \Illuminate\Http\UploadedFile) {
                // Handle file uploads
                $value = Storage::disk('public')->put('uploads', $value);
            }

            DB::beginTransaction();
            try {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
                DB::commit();
            } catch (Exception $e) {
                throw new Exception($e->getMessage());
            }
        }
    }
    /**
     * Get all settings in an associative array
     *
     * @return \Illuminate\Support\Collection
     */
    public function getSetting()
    {
        return Setting::pluck('value', 'key');
    }

    /**
     * Returns an associative array of font families with
     * their name as the value and id as the key.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getFonts()
    {
        return FontFamily::get();
    }
    public function deleteSetting($data)
    {
        DB::beginTransaction();
        try {
            Setting::where('key', $data['key'])->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
