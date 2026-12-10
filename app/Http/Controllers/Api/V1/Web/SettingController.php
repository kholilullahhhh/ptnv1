<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Http\Resources\Web\SettingResource;
use App\Services\FileUploadService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $service,
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * Get all grouped settings
     */
    public function index(): JsonResponse
    {
        $groupedSettings = $this->service->getAllGrouped();

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil diambil!',
            'data' => SettingResource::collection(
                collect($groupedSettings)->flatten(1)
            ),
            'grouped_settings' => $groupedSettings,
        ]);
    }

    /**
     * Update settings
     */
    public function update(SettingRequest $request): JsonResponse
    {
        $data = $request->except([
            '_token',
            'app_logo',
            'app_favicon',
        ]);

        // Handle app logo upload
        if ($request->hasFile('app_logo')) {
            $media = $this->fileUploadService->replace(
                $this->service->get('app_logo'),
                $request->file('app_logo'),
                'settings',
                'public'
            );

            $data['app_logo'] = $media->path;
        }

        // Handle app favicon upload
        if ($request->hasFile('app_favicon')) {
            $media = $this->fileUploadService->replace(
                $this->service->get('app_favicon'),
                $request->file('app_favicon'),
                'settings',
                'public'
            );

            $data['app_favicon'] = $media->path;
        }

        $this->service->updateMany($data);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil diperbarui!',
        ]);
    }

    /**
     * Clear settings cache
     */
    public function clearCache(): JsonResponse
    {
        $this->service->clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Cache pengaturan berhasil dibersihkan!',
        ]);
    }
}
