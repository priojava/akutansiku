<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\CompanyProvisioningService;
use App\Services\PasswordResetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    public function __construct(
        protected CompanyProvisioningService $provisioningService,
        protected PasswordResetService $passwordResetService
    ) {}

    /**
     * 1. Register Akun & Perusahaan Baru via API
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
        ]);

        // Buat User Owner
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
        ]);

        // Provisioning Perusahaan + 120 COA + Pengaturan Akuntansi
        $company = $this->provisioningService->provisionCompany([
            'name' => $validated['company_name'],
            'city' => $validated['city'] ?? 'Jakarta',
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['city'] ?? null,
        ], $user);

        $user->update(['default_company_id' => $company->id]);

        // Buat Token Sanctum
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi perusahaan dan pengguna berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'active_company' => [
                'id' => $company->id,
                'name' => $company->name,
                'city' => $company->city,
                'plan_type' => $company->plan_type ?? 'trial',
                'role' => 'admin',
            ],
            'accessible_companies' => [
                [
                    'id' => $company->id,
                    'name' => $company->name,
                    'role' => 'admin',
                ]
            ],
        ], 201);
    }

    /**
     * 2. Login & Dapatkan Bearer Token
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_name' => 'nullable|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial email atau password yang Anda masukkan tidak sesuai.'],
            ]);
        }

        // Tentukan Active Company
        $activeCompany = $user->defaultCompany 
            ?? $user->companies()->first() 
            ?? \App\Models\Company::where('owner_id', $user->id)->first()
            ?? \App\Models\Company::first();

        $deviceName = $validated['device_name'] ?? 'api_client';
        $token = $user->createToken($deviceName)->plainTextToken;

        $companies = $this->getUserAccessibleCompanies($user, $activeCompany);

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'is_superadmin' => (bool) $user->is_superadmin,
            ],
            'active_company' => $activeCompany ? [
                'id' => $activeCompany->id,
                'name' => $activeCompany->name,
                'city' => $activeCompany->city,
                'plan_type' => $activeCompany->plan_type ?? 'trial',
                'subscription_plan' => $activeCompany->subscription_plan ?? 'premium',
                'subscription_status' => $activeCompany->subscription_status ?? 'trial',
                'subscription_state' => $activeCompany->subscription_state ?? 'active',
                'remaining_days' => $activeCompany->remaining_days,
                'subscription_expires_at' => $activeCompany->subscription_expires_at?->format('d/m/Y'),
            ] : null,
            'accessible_companies' => $companies,
        ]);
    }

    /**
     * 3. Ambil Profil User & Daftar Perusahaan Milik Saya (GET /auth/me)
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $activeCompanyId = $this->getCompanyId($request);
        $activeCompany = \App\Models\Company::find($activeCompanyId);

        $companies = $this->getUserAccessibleCompanies($user, $activeCompany);

        return response()->json([
            'status' => 'success',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'is_superadmin' => (bool) $user->is_superadmin,
            ],
            'active_company' => $activeCompany ? [
                'id' => $activeCompany->id,
                'name' => $activeCompany->name,
                'city' => $activeCompany->city,
                'plan_type' => $activeCompany->plan_type ?? 'trial',
                'subscription_plan' => $activeCompany->subscription_plan ?? 'premium',
                'subscription_status' => $activeCompany->subscription_status ?? 'trial',
                'subscription_state' => $activeCompany->subscription_state ?? 'active',
                'remaining_days' => $activeCompany->remaining_days,
                'subscription_expires_at' => $activeCompany->subscription_expires_at?->format('d/m/Y'),
            ] : null,
            'accessible_companies' => $companies,
        ]);
    }

    /**
     * 4. Revoke Token (Logout API)
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            $user->currentAccessToken()?->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Token berhasil dicabut (Logout berhasil).',
        ]);
    }

    /**
     * 5. Google SSO Mobile (Login & Auto-Register dengan Akun Google)
     */
    public function googleAuth(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'nullable|string',
            'google_id' => 'nullable|string',
            'avatar' => 'nullable|string',
            'device_name' => 'nullable|string',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->orWhere(function ($q) use ($validated) {
            if (!empty($validated['google_id'])) {
                $q->where('google_id', $validated['google_id']);
            }
        })->first();

        if (!$user) {
            $userName = $validated['name'] ?: explode('@', $email)[0];
            $user = User::create([
                'name' => $userName,
                'email' => $email,
                'password' => Hash::make(Str::random(16)),
                'google_id' => $validated['google_id'] ?? ('g_' . Str::random(12)),
                'avatar' => $validated['avatar'] ?? null,
            ]);

            $companyName = 'Bisnis ' . $userName;
            $company = $this->provisioningService->provisionCompany([
                'name' => $companyName,
                'city' => 'Jakarta',
                'email' => $email,
                'plan_type' => 'premium',
            ], $user);

            $user->update(['default_company_id' => $company->id]);
        } else {
            if (!empty($validated['google_id']) && empty($user->google_id)) {
                $user->update(['google_id' => $validated['google_id']]);
            }
            if (!empty($validated['avatar']) && empty($user->avatar)) {
                $user->update(['avatar' => $validated['avatar']]);
            }
        }

        $activeCompany = $user->defaultCompany
            ?? $user->companies()->first()
            ?? Company::where('owner_id', $user->id)->first()
            ?? Company::first();

        $deviceName = $validated['device_name'] ?? 'Google Mobile Client';
        $token = $user->createToken($deviceName)->plainTextToken;

        $companies = $this->getUserAccessibleCompanies($user, $activeCompany);

        return response()->json([
            'status' => 'success',
            'message' => 'Autentikasi Google berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'is_superadmin' => (bool) $user->is_superadmin,
            ],
            'active_company' => $activeCompany ? [
                'id' => $activeCompany->id,
                'name' => $activeCompany->name,
                'city' => $activeCompany->city,
                'plan_type' => $activeCompany->plan_type ?? 'trial',
            ] : null,
            'accessible_companies' => $companies,
        ]);
    }

    /**
     * 6. Lupa Password - Kirim Kode OTP 6-Digit & Tautan via Email (Android / Mobile & API)
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $result = $this->passwordResetService->sendResetToken($validated['email']);

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
            'email' => $result['email'],
            'token_debug' => $result['token_debug'] ?? null,
            'reset_url' => $result['reset_url'] ?? null,
        ]);
    }

    /**
     * 7. Reset Password - Verifikasi Kode OTP & Perbarui Kata Sandi
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6',
            'password_confirmation' => 'nullable|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'token.required' => 'Kode verifikasi / token wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        if (isset($validated['password_confirmation']) && $validated['password'] !== $validated['password_confirmation']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Konfirmasi kata sandi tidak cocok.',
            ], 422);
        }

        $result = $this->passwordResetService->resetPassword(
            $validated['email'],
            $validated['token'],
            $validated['password']
        );

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
        ]);
    }

    /**
     * Dapatkan daftar perusahaan yang dapat diakses oleh user.
     * Super Administrator dapat mengakses semua perusahaan dalam platform.
     */
    protected function getUserAccessibleCompanies(User $user, ?Company $activeCompany)
    {
        if ($user->isSuperAdmin()) {
            return Company::all()->map(function ($comp) {
                return [
                    'id' => $comp->id,
                    'name' => $comp->name,
                    'city' => $comp->city,
                    'role' => 'superadmin',
                ];
            });
        }

        $companies = $user->companies()->get()->map(function ($comp) {
            return [
                'id' => $comp->id,
                'name' => $comp->name,
                'city' => $comp->city,
                'role' => $comp->pivot->role ?? 'member',
            ];
        });

        if ($companies->isEmpty() && $activeCompany) {
            $companies = collect([[
                'id' => $activeCompany->id,
                'name' => $activeCompany->name,
                'city' => $activeCompany->city,
                'role' => 'admin',
            ]]);
        }

        return $companies;
    }
}
