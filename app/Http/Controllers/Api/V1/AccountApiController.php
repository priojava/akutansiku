<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Department;
use App\Models\JournalItem;
use App\Models\PaymentMethod;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Tax;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountApiController extends Controller
{
    /**
     * 1. List Chart of Accounts (COA) / Akun Perkiraan
     */
    public function index(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        $query = Account::where('company_id', $companyId)->where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $accounts = $query->orderBy('code')->get();

        return response()->json([
            'status' => 'success',
            'data' => $accounts,
        ]);
    }

    /**
     * Tambah Akun COA Baru via API
     */
    public function store(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'code' => 'required_without:code_number|nullable|string|max:50',
            'code_prefix' => 'nullable|string|max:20',
            'code_number' => 'required_without:code|nullable|string|max:50',
            'type' => 'nullable|in:Debit,Credit,debit,credit',
            'initial_debit' => 'nullable|numeric|min:0',
            'initial_credit' => 'nullable|numeric|min:0',
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('accounts', 'id')->where('company_id', $companyId),
            ],
            'is_active' => 'nullable|boolean',
        ]);

        $fullCode = trim((string) ($validated['code'] ?? (($validated['code_prefix'] ?? '') . ($validated['code_number'] ?? ''))));

        if ($fullCode === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode akun COA wajib diisi.',
                'errors' => ['code' => ['Kode akun COA wajib diisi.']],
            ], 422);
        }

        if (Account::where('company_id', $companyId)->where('code', $fullCode)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => "Kode akun '{$fullCode}' sudah terdaftar pada perusahaan ini.",
                'errors' => ['code' => ["Kode akun '{$fullCode}' sudah digunakan."]],
            ], 422);
        }

        $creditCategories = [
            'Depresiasi & Amortisasi',
            'Akun Hutang',
            'Kewajiban Lancar Lainnya',
            'Kewajiban Jangka Panjang',
            'Modal',
            'Ekuitas',
            'Laba Ditahan',
            'Pendapatan',
            'Pendapatan Lainnya',
        ];

        $type = !empty($validated['type'])
            ? ucfirst(strtolower($validated['type']))
            : (in_array($validated['category'], $creditCategories, true) ? 'Credit' : 'Debit');

        $account = Account::create([
            'company_id' => $companyId,
            'code' => $fullCode,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'type' => $type,
            'initial_debit' => floatval($validated['initial_debit'] ?? 0),
            'initial_credit' => floatval($validated['initial_credit'] ?? 0),
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => $request->has('is_active') ? filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) : true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Akun COA '{$account->name}' ({$account->code}) berhasil ditambahkan.",
            'data' => $account,
        ], 201);
    }

    /**
     * Hapus Akun COA via API
     */
    public function destroy(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $account = Account::where('company_id', $companyId)->findOrFail($id);

        if ($account->code === '3-30999') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun penyeimbang sistem (3-30999) dilindungi dan tidak boleh dihapus.',
            ], 422);
        }

        $journalCount = JournalItem::where('account_id', $account->id)->count();
        if ($journalCount > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) tidak dapat dihapus karena sudah memiliki {$journalCount} riwayat mutasi jurnal transaksi.",
            ], 422);
        }

        $trxCount = Transaction::where('debit_account_id', $account->id)
            ->orWhere('credit_account_id', $account->id)
            ->count();
        if ($trxCount > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) masih terhubung dengan {$trxCount} transaksi dan tidak dapat dihapus.",
            ], 422);
        }

        if (($account->initial_debit ?? 0) > 0 || ($account->initial_credit ?? 0) > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) memiliki saldo awal. Silakan nol-kan terlebih dahulu saldo awalnya jika ingin menghapus akun ini.",
            ], 422);
        }

        if (PaymentMethod::where('account_id', $account->id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) sedang digunakan oleh Metode Pembayaran.",
            ], 422);
        }

        $isTax = Tax::where('account_id', $account->id)
            ->orWhere('purchase_account_id', $account->id)
            ->orWhere('sales_account_id', $account->id)
            ->exists();
        if ($isTax) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) sedang digunakan dalam pengaturan Pajak.",
            ], 422);
        }

        $isAsset = Asset::where('asset_account_id', $account->id)
            ->orWhere('accumulated_depreciation_account_id', $account->id)
            ->orWhere('expense_account_id', $account->id)
            ->exists();
        if ($isAsset) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun '{$account->name}' ({$account->code}) sedang digunakan dalam Master Data Aset Tetap.",
            ], 422);
        }

        $accountName = $account->name;
        $accountCode = $account->code;
        $account->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Akun COA '{$accountName}' ({$accountCode}) berhasil dihapus.",
        ]);
    }

    /**
     * Update Saldo Awal Akun COA
     */
    public function updateInitialBalances(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $company = Company::find($companyId);

        if ($company && $company->is_initial_balance_locked) {
            return response()->json([
                'status' => 'error',
                'message' => 'Saldo awal telah dikunci untuk keamanan data. Silakan buka kunci jika ingin mengubah.',
            ], 422);
        }

        $validated = $request->validate([
            'conversion_date' => 'required|date',
            'balances' => 'required|array',
            'balances.*.id' => [
                'required',
                Rule::exists('accounts', 'id')->where('company_id', $companyId),
            ],
            'balances.*.initial_debit' => 'nullable|numeric|min:0',
            'balances.*.initial_credit' => 'nullable|numeric|min:0',
        ]);

        if ($company) {
            $company->update(['conversion_date' => $validated['conversion_date']]);
        }

        foreach ($validated['balances'] as $bal) {
            Account::where('company_id', $companyId)
                ->where('id', $bal['id'])
                ->update([
                    'initial_debit' => floatval($bal['initial_debit'] ?? 0),
                    'initial_credit' => floatval($bal['initial_credit'] ?? 0),
                ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Saldo awal akun berhasil diperbarui.',
        ]);
    }

    /**
     * 2. Master Kontak (Filterable by type: vendor, customer, employee, other)
     */
    public function contacts(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $query = Contact::where('company_id', $companyId);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $contacts = $query->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $contacts,
        ]);
    }

    /**
     * Shortcut: Khusus Vendor
     */
    public function vendors(Request $request): JsonResponse
    {
        $request->merge(['type' => 'vendor']);
        return $this->contacts($request);
    }

    /**
     * Shortcut: Khusus Customer / Klien
     */
    public function customers(Request $request): JsonResponse
    {
        $request->merge(['type' => 'customer']);
        return $this->contacts($request);
    }

    /**
     * Tambah Kontak Baru via API (Customer / Vendor / Karyawan / Kandidat)
     */
    public function storeContact(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:customer,vendor,employee,other',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        $contact = Contact::create([
            'company_id' => $companyId,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kontak berhasil ditambahkan.',
            'data' => $contact,
        ], 201);
    }

    /**
     * Detail Kontak via API
     */
    public function showContact(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $contact = Contact::where('company_id', $companyId)->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $contact,
        ]);
    }

    /**
     * Update Kontak via API (PUT / PATCH)
     */
    public function updateContact(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $contact = Contact::where('company_id', $companyId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:customer,vendor,employee,other',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        $contact->update([
            'name' => array_key_exists('name', $validated) ? $validated['name'] : $contact->name,
            'type' => array_key_exists('type', $validated) ? $validated['type'] : $contact->type,
            'phone' => array_key_exists('phone', $validated) ? $validated['phone'] : $contact->phone,
            'email' => array_key_exists('email', $validated) ? $validated['email'] : $contact->email,
            'address' => array_key_exists('address', $validated) ? $validated['address'] : $contact->address,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kontak berhasil diperbarui.',
            'data' => $contact->fresh(),
        ]);
    }

    /**
     * Hapus Kontak via API
     */
    public function destroyContact(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $contact = Contact::where('company_id', $companyId)->findOrFail($id);

        $name = $contact->name;
        $contact->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Kontak '{$name}' berhasil dihapus.",
        ]);
    }

    /**
     * 3. Master Departemen
     */
    public function departments(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $query = Department::where('company_id', $companyId)->withCount(['projects', 'transactions']);

        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $departments,
        ]);
    }

    public function showDepartment(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $department = Department::where('company_id', $companyId)
            ->with(['projects' => function ($q) {
                $q->with('parent')->withCount('transactions');
            }])
            ->withCount(['projects', 'transactions'])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $department,
        ]);
    }

    /**
     * Tambah Departemen Baru via API
     */
    public function storeDepartment(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $department = Department::create([
            'company_id' => $companyId,
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Departemen berhasil ditambahkan.',
            'data' => $department,
        ], 201);
    }

    /**
     * Update Departemen via API
     */
    public function updateDepartment(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $department = Department::where('company_id', $companyId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $department->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? $department->code,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $department->description,
            'is_active' => $request->has('is_active') ? filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) : $department->is_active,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Departemen berhasil diperbarui.',
            'data' => $department->fresh()->loadCount(['projects', 'transactions']),
        ]);
    }

    /**
     * Hapus Departemen via API
     */
    public function destroyDepartment(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $department = Department::where('company_id', $companyId)->findOrFail($id);

        if ($department->transactions()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Departemen tidak dapat dihapus karena sudah memiliki riwayat transaksi.',
            ], 422);
        }

        if ($department->projects()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Departemen tidak dapat dihapus karena masih terhubung dengan master proyek.',
            ], 422);
        }

        $name = $department->name;
        $department->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Departemen '{$name}' berhasil dihapus.",
        ]);
    }

    /**
     * 4. Master Proyek (Project) & Sub-Proyek
     */
    public function projects(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $query = Project::with(['department', 'parent', 'subProjects.department'])
            ->withCount(['transactions', 'subProjects'])
            ->where('company_id', $companyId);

        // Filter tipe: parent / main (hanya proyek utama) atau sub / child (hanya sub-proyek)
        $type = $request->input('type', $request->input('filter'));
        if ($type === 'parent' || $type === 'main' || $type === 'parents_only' || $request->boolean('parents_only')) {
            $query->whereNull('parent_id');
        } elseif ($type === 'sub' || $type === 'sub_projects' || $type === 'subs_only' || $request->boolean('subs_only')) {
            $query->whereNotNull('parent_id');
        }

        if ($request->has('is_sub')) {
            if (filter_var($request->is_sub, FILTER_VALIDATE_BOOLEAN)) {
                $query->whereNotNull('parent_id');
            } else {
                $query->whereNull('parent_id');
            }
        }

        if ($request->filled('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === 'parents_only') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        if ($request->filled('department_id')) {
            $deptId = $request->department_id;
            $query->where(function ($q) use ($deptId) {
                $q->where('department_id', $deptId)
                  ->orWhereHas('subProjects', function ($sq) use ($deptId) {
                      $sq->where('department_id', $deptId);
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')
            ->get()
            ->map(function ($p) {
                $arr = $p->toArray();
                $arr['is_sub_project'] = (bool) $p->parent_id;
                $arr['full_name'] = $p->full_name;
                $arr['parent_name'] = $p->parent?->name;
                return $arr;
            });

        return response()->json([
            'status' => 'success',
            'data' => $projects,
        ]);
    }

    /**
     * Detail Proyek / Sub-proyek
     */
    public function showProject(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $project = Project::with(['department', 'parent', 'subProjects.department'])
            ->withCount(['transactions', 'subProjects'])
            ->where('company_id', $companyId)
            ->findOrFail($id);

        $data = $project->toArray();
        $data['is_sub_project'] = (bool) $project->parent_id;
        $data['full_name'] = $project->full_name;
        $data['parent_name'] = $project->parent?->name;
        $data['total_income'] = $project->total_income;
        $data['total_expense'] = $project->total_expense;
        $data['net_profit'] = $project->net_profit;

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    /**
     * Khusus List Sub-Proyek
     */
    public function subProjects(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $query = Project::with(['department', 'parent'])
            ->withCount('transactions')
            ->where('company_id', $companyId)
            ->whereNotNull('parent_id');

        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $subProjects = $query->orderBy('name')->get()->map(function ($p) {
            $arr = $p->toArray();
            $arr['is_sub_project'] = true;
            $arr['parent_name'] = $p->parent?->name;
            $arr['full_name'] = $p->full_name;
            return $arr;
        });

        return response()->json([
            'status' => 'success',
            'data' => $subProjects,
        ]);
    }

    /**
     * List Sub-proyek di bawah Proyek Induk Tertentu
     */
    public function subProjectsOfParent(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $parent = Project::where('company_id', $companyId)->findOrFail($id);

        $subProjects = Project::with(['department'])
            ->withCount('transactions')
            ->where('company_id', $companyId)
            ->where('parent_id', $parent->id)
            ->orderBy('name')
            ->get()
            ->map(function ($p) use ($parent) {
                $arr = $p->toArray();
                $arr['is_sub_project'] = true;
                $arr['parent_name'] = $parent->name;
                $arr['full_name'] = "{$parent->name} > {$p->name}";
                return $arr;
            });

        return response()->json([
            'status' => 'success',
            'parent_project' => [
                'id' => $parent->id,
                'name' => $parent->name,
                'code' => $parent->code,
            ],
            'data' => $subProjects,
        ]);
    }

    /**
     * Tambah Sub-proyek langsung ke Proyek Induk Tertentu
     */
    public function storeSubProjectOfParent(int $id, Request $request): JsonResponse
    {
        $request->merge(['parent_id' => $id]);
        return $this->storeProject($request);
    }

    /**
     * Tambah Proyek / Sub-proyek Baru via API
     */
    public function storeProject(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        // Auto-resolve parent_name jika dikirim nama induk
        $parentId = $request->input('parent_id');
        if (!$parentId && $request->filled('parent_name')) {
            $parentName = trim((string) $request->input('parent_name'));
            $parent = Project::firstOrCreate(
                ['company_id' => $companyId, 'name' => $parentName, 'parent_id' => null],
                ['department_id' => $request->input('department_id'), 'status' => 'active']
            );
            $parentId = $parent->id;
            $request->merge(['parent_id' => $parentId]);
        }

        // Auto-resolve department_name jika dikirim nama departemen
        $departmentId = $request->input('department_id');
        if (!$departmentId && $request->filled('department_name')) {
            $deptName = trim((string) $request->input('department_name'));
            $dept = Department::firstOrCreate(
                ['company_id' => $companyId, 'name' => $deptName],
                ['is_active' => true]
            );
            $departmentId = $dept->id;
            $request->merge(['department_id' => $departmentId]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:projects,id',
            'department_id' => 'nullable|exists:departments,id',
            'contract_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:active,completed,on_hold',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'company_id' => $companyId,
            'parent_id' => $validated['parent_id'] ?? null,
            'department_id' => $validated['department_id'] ?? null,
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'contract_amount' => $validated['contract_amount'] ?? 0,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'description' => $validated['description'] ?? null,
        ]);

        $typeLabel = $project->parent_id ? 'Sub-proyek' : 'Proyek';
        return response()->json([
            'status' => 'success',
            'message' => "{$typeLabel} berhasil ditambahkan.",
            'data' => $project->load(['department', 'parent', 'subProjects']),
        ], 201);
    }

    /**
     * Update Proyek / Sub-proyek via API
     */
    public function updateProject(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $project = Project::where('company_id', $companyId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:projects,id',
            'department_id' => 'nullable|exists:departments,id',
            'contract_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:active,completed,on_hold',
            'description' => 'nullable|string',
        ]);

        if (!empty($validated['parent_id']) && (int) $validated['parent_id'] === $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proyek tidak bisa menjadi sub-proyek dari dirinya sendiri.',
            ], 422);
        }

        $project->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? $project->code,
            'parent_id' => array_key_exists('parent_id', $validated) ? $validated['parent_id'] : $project->parent_id,
            'department_id' => array_key_exists('department_id', $validated) ? $validated['department_id'] : $project->department_id,
            'contract_amount' => array_key_exists('contract_amount', $validated) ? $validated['contract_amount'] : $project->contract_amount,
            'start_date' => array_key_exists('start_date', $validated) ? $validated['start_date'] : $project->start_date,
            'end_date' => array_key_exists('end_date', $validated) ? $validated['end_date'] : $project->end_date,
            'status' => $validated['status'] ?? $project->status,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $project->description,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Proyek berhasil diperbarui.',
            'data' => $project->fresh()->load(['department', 'parent', 'subProjects']),
        ]);
    }

    /**
     * Hapus Proyek / Sub-proyek via API
     */
    public function destroyProject(int $id, Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $project = Project::where('company_id', $companyId)->findOrFail($id);

        if ($project->subProjects()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proyek tidak dapat dihapus karena masih memiliki sub-proyek. Hapus atau pindahkan sub-proyek terlebih dahulu.',
            ], 422);
        }

        if ($project->transactions()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proyek tidak dapat dihapus karena sudah memiliki riwayat transaksi.',
            ], 422);
        }

        $name = $project->name;
        $project->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Proyek '{$name}' berhasil dihapus.",
        ]);
    }

    /**
     * 5. Master Tag / Label
     */
    public function tags(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $query = Tag::where('company_id', $companyId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $tags = $query->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $tags,
        ]);
    }

    /**
     * Tambah Tag Baru via API
     */
    public function storeTag(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'nullable|string|max:20',
        ]);

        $tag = Tag::create([
            'company_id' => $companyId,
            'name' => $validated['name'],
            'color' => $validated['color'] ?: '#3b82f6',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Tag berhasil ditambahkan.',
            'data' => $tag,
        ], 201);
    }

    /**
     * Master Cara Pembayaran
     */
    public function paymentMethods(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $methods = PaymentMethod::with('account')->where('company_id', $companyId)->get();

        return response()->json([
            'status' => 'success',
            'data' => $methods,
        ]);
    }

    /**
     * 6. Master Bundle (Mengambil Semua Master Data Sekaligus untuk Form Aplikasi Eksternal)
     */
    public function masterBundle(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $projects = Project::where('company_id', $companyId)
            ->with(['department', 'parent'])
            ->where('status', 'active')
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')
            ->get()
            ->map(function ($p) {
                $arr = $p->toArray();
                $arr['is_sub_project'] = (bool) $p->parent_id;
                $arr['full_name'] = $p->full_name;
                $arr['parent_name'] = $p->parent?->name;
                return $arr;
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'accounts' => Account::where('company_id', $companyId)->where('is_active', true)->orderBy('code')->get(),
                'vendors' => Contact::where('company_id', $companyId)->where('type', 'vendor')->orderBy('name')->get(),
                'customers' => Contact::where('company_id', $companyId)->where('type', 'customer')->orderBy('name')->get(),
                'departments' => Department::where('company_id', $companyId)->where('is_active', true)->withCount(['projects', 'transactions'])->orderBy('name')->get(),
                'projects' => $projects,
                'parent_projects' => $projects->filter(fn($p) => !$p['is_sub_project'])->values(),
                'sub_projects' => $projects->filter(fn($p) => $p['is_sub_project'])->values(),
                'tags' => Tag::where('company_id', $companyId)->orderBy('name')->get(),
                'payment_methods' => PaymentMethod::with('account')->where('company_id', $companyId)->get(),
                'taxes' => Tax::where('company_id', $companyId)->get(),
            ],
        ]);
    }
}

