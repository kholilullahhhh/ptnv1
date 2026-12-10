<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Http\Resources\Web\ProfileResource;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct(
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * Get personal profile
     */
    public function index()
    {
        $user = auth()->user();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diambil!',
            'data' => new ProfileResource($user),
        ]);
    }

    /**
     * Update profile info
     */
    public function update(ProfileRequest $request)
    {
        $user = auth()->user();

        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $media = $this->fileUploadService->replace(
                $user->avatar,
                $request->file('avatar'),
                'avatars',
                options: [
                    'width' => 300,
                    'height' => 300,
                    'crop' => true,
                ]
            );

            $data['avatar'] = $media->path;
        }

        $user->update($data);

        $user->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!',
            'data' => new ProfileResource($user),
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = auth()->user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah!',
        ]);
    }
}
