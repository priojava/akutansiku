<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Dapatkan entitas perusahaan yang sedang aktif dari session / user default
     */
    protected function getActiveCompany(): Company
    {
        $user = auth()->user();
        $activeCompanyId = session('active_company_id') ?? $user?->default_company_id;
        
        if ($user && !$user->isSuperAdmin()) {
            $company = $user->companies()->where('companies.id', $activeCompanyId)->first()
                ?? Company::where('id', $activeCompanyId)->where('owner_id', $user->id)->first();
            
            if (!$company) {
                $company = $user->companies()->first() ?? Company::where('owner_id', $user->id)->first();
                if ($company) {
                    session(['active_company_id' => $company->id]);
                }
            }
            if ($company) {
                return $company->load('settings');
            }
        }

        return Company::with('settings')->find($activeCompanyId) 
            ?? Company::first() 
            ?? Company::create([
                'name' => 'Dapur Gemoy',
                'plan_type' => 'premium',
                'city' => 'Bekasi Kota',
                'is_initial_balance_locked' => false,
            ]);
    }

    /**
     * Dapatkan ID perusahaan yang sedang aktif dengan Validasi Hak Akses Tenant (Tenant Guard)
     */
    protected function getCompanyId(Request $request): int
    {
        $user = $request->user('sanctum')
            ?? ($request->bearerToken() ? auth('sanctum')->setRequest($request)->user() : null)
            ?? $request->user()
            ?? auth()->user();

        $targetCompanyId = null;

        if ($request->hasHeader('X-Company-Id')) {
            $targetCompanyId = (int) $request->header('X-Company-Id');
        } elseif ($request->filled('company_id')) {
            $targetCompanyId = (int) $request->input('company_id');
        }

        // Jika request dari API (/api/*) dan user tidak terautentikasi (kecuali saat unit test)
        if ($request->is('api/*') && !$user && !app()->runningUnitTests()) {
            abort(response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated (401): Token autentikasi Bearer diperlukan atau tidak valid.'
            ], 401));
        }

        // Jika user terautentikasi (via Token Sanctum atau Session Web)
        if ($user && !$user->isSuperAdmin()) {
            if ($targetCompanyId && Company::where('id', $targetCompanyId)->exists()) {
                // Periksa apakah user memiliki hak akses ke company target
                $hasAccess = $user->companies()->where('companies.id', $targetCompanyId)->exists()
                    || ((int) $user->default_company_id === $targetCompanyId)
                    || Company::where('id', $targetCompanyId)->where('owner_id', $user->id)->exists();

                if (!$hasAccess) {
                    abort(response()->json([
                        'status' => 'error',
                        'message' => "Akses Ditolak (403 Forbidden): Akun Anda ({$user->email}) tidak memiliki hak akses ke entitas Perusahaan ID {$targetCompanyId}. Silakan periksa kembali Header X-Company-Id Anda."
                    ], 403));
                }

                return $targetCompanyId;
            }

            // Jika klien tidak mengirimkan ID, otomatis gunakan default company user JIKA ADA DI DB
            if ($user->default_company_id && Company::where('id', $user->default_company_id)->exists()) {
                return (int) $user->default_company_id;
            }

            $userFirstCompany = $user->companies()->first() ?? Company::where('owner_id', $user->id)->first();
            if ($userFirstCompany) {
                if ($user->default_company_id !== $userFirstCompany->id) {
                    $user->update(['default_company_id' => $userFirstCompany->id]);
                }
                return (int) $userFirstCompany->id;
            }

            $firstCompany = Company::first();
            if ($firstCompany) {
                return (int) $firstCompany->id;
            }
        }

        // Fallback untuk Session Web atau Pengujian
        if ($targetCompanyId && Company::where('id', $targetCompanyId)->exists()) {
            return $targetCompanyId;
        }

        if (session()->has('active_company_id') && Company::where('id', session('active_company_id'))->exists()) {
            return (int) session('active_company_id');
        }

        return (int) ($this->getActiveCompany()->id ?? (Company::value('id') ?? 1));
    }
}
