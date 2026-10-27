<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Company;
use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use App\Services\FinancialReportService;
use App\Services\JournalEntryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectHierarchyAndReportsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Company $company;
    protected Department $dept;
    protected Project $parentProject;
    protected Project $subProject;
    protected Account $kasAccount;
    protected Account $pendapatanAccount;
    protected Account $bebanAccount;
    protected FinancialReportService $reportService;
    protected JournalEntryService $journalService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->company = Company::create([
            'name' => 'PT Sukses Mandiri',
            'owner_id' => $this->user->id,
        ]);
        $this->company->users()->attach($this->user->id, ['role' => 'owner']);
        $this->actingAs($this->user);
        session(['active_company_id' => $this->company->id]);

        $this->dept = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Divisi Operasional',
            'code' => 'OPS',
            'is_active' => true,
        ]);

        $this->parentProject = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Proyek Gedung A',
            'code' => 'PGA',
            'status' => 'active',
            'department_id' => $this->dept->id,
        ]);

        $this->subProject = Project::create([
            'company_id' => $this->company->id,
            'parent_id' => $this->parentProject->id,
            'name' => 'Pondasi Gedung A',
            'code' => 'SUB-PGA-1',
            'status' => 'active',
            'department_id' => $this->dept->id,
        ]);

        $this->kasAccount = Account::create([
            'company_id' => $this->company->id,
            'code' => '1-10001',
            'name' => 'Kas Utama',
            'category' => 'Kas & Bank',
            'type' => 'Debit',
            'is_active' => true,
        ]);

        $this->pendapatanAccount = Account::create([
            'company_id' => $this->company->id,
            'code' => '4-40001',
            'name' => 'Pendapatan Proyek',
            'category' => 'Pendapatan',
            'type' => 'Credit',
            'is_active' => true,
        ]);

        $this->bebanAccount = Account::create([
            'company_id' => $this->company->id,
            'code' => '6-60001',
            'name' => 'Beban Operasional',
            'category' => 'Beban',
            'type' => 'Debit',
            'is_active' => true,
        ]);

        $this->reportService = app(FinancialReportService::class);
        $this->journalService = app(JournalEntryService::class);
    }

    public function test_quick_single_transaction_saves_department_and_subproject(): void
    {
        $response = $this->post(route('transactions.store'), [
            'entry_mode' => 'simple',
            'date' => '2026-10-26',
            'time' => '10:00',
            'type' => 'income',
            'debit_account_id' => $this->kasAccount->id,
            'credit_account_id' => $this->pendapatanAccount->id,
            'amount' => '500.000',
            'notes' => 'Pembayaran Termin Pondasi',
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
        ]);

        $response->assertRedirect(route('transactions.history'));
        $this->assertDatabaseHas('transactions', [
            'company_id' => $this->company->id,
            'amount' => 500000,
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
        ]);
    }

    public function test_compound_transaction_saves_department_and_subproject(): void
    {
        $response = $this->post(route('transactions.store'), [
            'entry_mode' => 'multi',
            'date' => '2026-10-26',
            'time' => '11:00',
            'notes' => 'Belanja Material Semen dan Besi',
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
            'items' => [
                ['account_id' => $this->bebanAccount->id, 'debit' => '300.000', 'credit' => '', 'memo' => 'Beli Semen'],
                ['account_id' => $this->kasAccount->id, 'debit' => '', 'credit' => '300.000', 'memo' => 'Bayar Kas'],
            ],
        ]);

        $response->assertRedirect(route('transactions.history'));
        $this->assertDatabaseHas('transactions', [
            'company_id' => $this->company->id,
            'amount' => 300000,
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
        ]);
    }

    public function test_general_journal_filters_by_department_and_project(): void
    {
        // 1. Catat transaksi 1 pada sub-project
        $this->journalService->recordTransaction($this->company->id, [
            'date' => '2026-10-26',
            'time' => '10:00',
            'type' => 'income',
            'debit_account_id' => $this->kasAccount->id,
            'credit_account_id' => $this->pendapatanAccount->id,
            'amount' => 1000000,
            'notes' => 'Pendapatan Sub Proyek 1',
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
        ], $this->user->id);

        // 2. Query jurnal filter by department
        $jrnDept = $this->reportService->getJournalReport($this->company->id, '2026-10-01', '2026-10-31', null, null, null, null, null, $this->dept->id);
        $this->assertEquals(1, $jrnDept['total_entries']);
        $this->assertEquals($this->dept->name, $jrnDept['entries'][0]['department_name']);
        $this->assertEquals($this->subProject->name, $jrnDept['entries'][0]['project_name']);
        $this->assertTrue($jrnDept['entries'][0]['is_sub_project']);

        // 3. Query jurnal filter by parent project (harus mencakup sub-projectnya juga!)
        $jrnParent = $this->reportService->getJournalReport($this->company->id, '2026-10-01', '2026-10-31', null, null, null, null, $this->parentProject->id, null);
        $this->assertEquals(1, $jrnParent['total_entries']);
    }

    public function test_profit_and_loss_rolls_up_parent_project_and_filters_subproject_and_department(): void
    {
        // Catat pendapatan di sub-project
        $this->journalService->recordTransaction($this->company->id, [
            'date' => '2026-10-26',
            'time' => '10:00',
            'type' => 'income',
            'debit_account_id' => $this->kasAccount->id,
            'credit_account_id' => $this->pendapatanAccount->id,
            'amount' => 2000000,
            'notes' => 'Pendapatan Sub Proyek',
            'department_id' => $this->dept->id,
            'project_id' => $this->subProject->id,
        ], $this->user->id);

        // Catat beban langsung di proyek utama
        $this->journalService->recordTransaction($this->company->id, [
            'date' => '2026-10-26',
            'time' => '11:00',
            'type' => 'expense',
            'debit_account_id' => $this->bebanAccount->id,
            'credit_account_id' => $this->kasAccount->id,
            'amount' => 500000,
            'notes' => 'Beban Proyek Utama',
            'department_id' => $this->dept->id,
            'project_id' => $this->parentProject->id,
        ], $this->user->id);

        // 1. Filter Laba Rugi per Proyek Utama (Harus Konsolidasi: Pendapatan Sub 2.000.000 + Beban Utama 500.000 = Laba 1.500.000)
        $plParent = $this->reportService->getProfitAndLoss($this->company->id, '2026-10-01', '2026-10-31', null, $this->parentProject->id);
        $this->assertEquals(2000000, $plParent['total_pendapatan']);
        $this->assertEquals(500000, $plParent['total_beban_operasional']);
        $this->assertEquals(1500000, $plParent['laba_bersih']);

        // 2. Filter Laba Rugi spesifik per Sub-Proyek (Hanya Pendapatan 2.000.000, Beban 0 = Laba 2.000.000)
        $plSub = $this->reportService->getProfitAndLoss($this->company->id, '2026-10-01', '2026-10-31', null, $this->subProject->id);
        $this->assertEquals(2000000, $plSub['total_pendapatan']);
        $this->assertEquals(0, $plSub['total_beban_operasional']);
        $this->assertEquals(2000000, $plSub['laba_bersih']);

        // 3. Filter Laba Rugi per Departemen
        $plDept = $this->reportService->getProfitAndLoss($this->company->id, '2026-10-01', '2026-10-31', null, null, $this->dept->id);
        $this->assertEquals(2000000, $plDept['total_pendapatan']);
        $this->assertEquals(500000, $plDept['total_beban_operasional']);
        $this->assertEquals(1500000, $plDept['laba_bersih']);

        // 4. Laporan Komparatif Matrix per Konsolidasi Proyek Utama (parent_project)
        $matrixParent = $this->reportService->getProfitAndLossByProject($this->company->id, '2026-10-01', '2026-10-31', 'parent_project');
        $this->assertArrayHasKey($this->parentProject->id, $matrixParent['columns']);
        $this->assertEquals(1500000, $matrixParent['net_profit_after_tax'][$this->parentProject->id]);

        // 5. Laporan Komparatif Matrix per Departemen
        $matrixDept = $this->reportService->getProfitAndLossByProject($this->company->id, '2026-10-01', '2026-10-31', 'department');
        $this->assertArrayHasKey($this->dept->id, $matrixDept['columns']);
        $this->assertEquals(1500000, $matrixDept['net_profit_after_tax'][$this->dept->id]);
    }
}
