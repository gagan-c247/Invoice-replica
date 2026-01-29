<?php

namespace App\Http\Controllers\Admin\Api;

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
    /**
     * Constructor
     *
     * @param SettingService $settingService The setting service instance to inject.
     */
    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }
    /**
     * Update the application settings.
     *
     * This method validates the request data using the SettingRequest class.
     * If the validation fails, it returns a JSON response with a 422 error message.
     * If the validation succeeds, it updates the settings using the SettingService.
     * If an error occurs during the update process, it catches the exception and returns a JSON response with an error message.
     * On success, it returns a JSON response with a success message.
     *
     * @param \App\Http\Requests\Admin\Settings\SettingRequest $request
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
     * Retrieve the current application settings.
     *
     * This method fetches the settings data using the SettingService.
     * If no settings are found, it returns a JSON response with a 404 error message.
     * On success, it returns a JSON response with the settings data and a success message.
     * If an error occurs during retrieval, it catches the exception and returns a JSON response with an error message.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSetting()
    {
        try {
            $data = $this->settingService->getSetting();
            if (empty($data)) {
                return $this->getResponseCode(code: 404, message: 'Settings not found');
            }
            return $this->getResponseCode(code: 200, message: 'Settings fetched successfully', data: $data);
        } catch (Exception $e) {
            return $this->getResponseCode(code: 500, message: $e->getMessage(), error: $e->getMessage());
        }
    }
    /**
     * Delete a setting
     *
     * @param DeleteSettingRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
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
