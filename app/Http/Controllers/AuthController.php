<?php

namespace App\Http\Controllers;

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Services\ActivityLogService;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Pilihan tipe akun yang boleh mendaftar, dipetakan ke slug role.
     * "Ketua Petani" dan "Petani" hanya label berbeda untuk role farmer.
     */
    protected const REGISTRATION_ROLES = [
        'ketua_petani' => 'farmer',
        'petani' => 'farmer',
        'pembeli' => 'buyer',
    ];

    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function showLogin()
    {
        return view('pages.authentications.auth-login-basic');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['email'] = trim(strtolower($credentials['email']));

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Log aktivitas login
            $this->activityLogService->logLogin();
            
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        // Check if registration is allowed
        if (get_setting('allow_registration', '1') !== '1') {
            return redirect()->route('login')->with('error', 'Registrasi saat ini sedang dinonaktifkan.');
        }

        $groups = FarmerGroup::active()
            ->withCount('profiles')
            ->orderBy('name')
            ->get(['id', 'name', 'village', 'district']);

        return view('pages.authentications.auth-register-basic', compact('groups'));
    }

    public function register(Request $request)
    {
        if (get_setting('allow_registration', '1') !== '1') {
            return redirect()->route('login')->with('error', 'Registrasi saat ini sedang dinonaktifkan.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::in(array_keys(self::REGISTRATION_ROLES))],
            'terms' => ['accepted'],
        ];

        // Ketua Petani membuat kelompok baru; Petani memilih kelompok yang sudah ada.
        if ($request->input('role') === 'ketua_petani') {
            $rules['group_name'] = ['required', 'string', 'max:150'];
            $rules['group_address'] = ['nullable', 'string', 'max:1000'];
            $rules['group_phone'] = ['nullable', 'string', 'max:30'];
        } elseif ($request->input('role') === 'petani') {
            $rules['farmer_group_id'] = [
                'required',
                'integer',
                Rule::exists('farmer_groups', 'id')->where(function ($query) {
                    $query->where('status', 'active')->whereNull('deleted_at');
                }),
            ];
        }

        $validated = $request->validate($rules, [
            'group_name.required' => 'Nama kelompok wajib diisi untuk Ketua Petani.',
            'farmer_group_id.required' => 'Pilih kelompok petani Anda.',
            'farmer_group_id.exists' => 'Kelompok yang dipilih tidak tersedia.',
        ]);

        // Hanya role yang ada di peta registrasi yang boleh dipakai.
        $roleSlug = self::REGISTRATION_ROLES[$validated['role']];
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['name' => $roleSlug === 'farmer' ? 'Farmer' : 'Pembeli']
        );

        $isLeader = $validated['role'] === 'ketua_petani';
        $isFarmer = $roleSlug === 'farmer';

        [$user, $groupName] = DB::transaction(function () use ($validated, $role, $isFarmer, $isLeader) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $role->id,
            ]);

            if (! $isFarmer) {
                return [$user, null];
            }

            if ($isLeader) {
                $group = FarmerGroup::create([
                    'name' => $validated['group_name'],
                    'leader_user_id' => $user->id,
                    'address' => $validated['group_address'] ?? null,
                    'phone' => $validated['group_phone'] ?? null,
                    'status' => 'active',
                ]);
            } else {
                $group = FarmerGroup::active()->findOrFail($validated['farmer_group_id']);
            }

            FarmerProfile::create([
                'user_id' => $user->id,
                'farmer_group_id' => $group->id,
                'joined_at' => now()->toDateString(),
            ]);

            return [$user, $group->name];
        });

        Auth::login($user);

        $roleLabel = match ($validated['role']) {
            'pembeli' => 'Pembeli',
            'ketua_petani' => 'Ketua Petani',
            default => 'Petani',
        };

        // Log aktivitas register
        $logMessage = "User baru terdaftar sebagai {$roleLabel}";
        if ($groupName) {
            $logMessage .= " pada kelompok {$groupName}";
        }
        $this->activityLogService->log('register', $logMessage, $user);

        $success = match (true) {
            $isLeader => "Registrasi berhasil! Kelompok \"{$groupName}\" dibuat dan Anda tercatat sebagai ketua.",
            $isFarmer => "Registrasi berhasil! Anda tergabung dalam kelompok \"{$groupName}\".",
            default => "Registrasi berhasil! Selamat datang sebagai {$roleLabel}.",
        };

        return redirect()->intended(route('dashboard'))->with('success', $success);
    }

    public function logout(Request $request)
    {
        // Log aktivitas logout sebelum logout
        $this->activityLogService->logLogout();
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
