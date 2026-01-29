<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\DeleteSettingRequest;
use App\Http\Requests\Admin\Settings\SettingRequest;
use App\Services\Admin\Setting\SettingService;
use App\Traits\ResponseCodeTrait;
use Exception;

class SettingsController extends Controller
{
    use ResponseCodeTrait;
    protected $settingService;
    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }
    /**
     * Updates the settings with the given data
     *
     * @param SettingRequest $request
     *
     * @throws Exception If an error occurs while updating the settings
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSetting(SettingRequest $request)
    {
        $validated = $request->validated();
        try {
            $this->settingService->updateSetting($validated);
            return $this->getResponseCode(code: 201, message: 'Settings updated successfully');
        } catch (Exception $e) {
            return $this->getResponseCode(code: 500, message: $e->getMessage(), error: $e->getMessage());
        }
    }
    /**
     * Renders the settings page view and passes the settings and fonts data
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function getSetting()
    {
        $data = $this->settingService->getSetting();
        $fonts = $this->settingService->getFonts();
        return view('admin.settings.index', compact(
            'data',
            'fonts'
        ));
    }
    public function deleteSetting(DeleteSettingRequest $request)
    {
        $validated = $request->validated();
        try {
            $this->settingService->deleteSetting($validated);
            return $this->getResponseCode(code: 201, message: 'Setting deleted successfully');
        } catch (Exception $e) {
            return $this->getResponseCode(code: 500, message: $e->getMessage(), error: $e->getMessage());
        }
    }
}
