<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\AccountingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RestApiProjectDepartmentJournalReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccountingSeeder::class);
        $this->company = Company::first();
        $this->user = User::first();
        Sanctum::actingAs($this->user);
    }

    public function test_departments_crud_via_rest_api(): void
    {
        // 1. Create Department
        $createRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/departments', [
                'name' => 'Divisi HRD & Legal',
                'code' => 'HR-LEG',
                'description' => 'Departemen sumber daya manusia dan hukum',
                'is_active' => true,
            ]);

        $createRes->assertStatus(201);
        $createRes->assertJsonFragment([
            'status' => 'success',
            'name' => 'Divisi HRD & Legal',
            'code' => 'HR-LEG',
        ]);
        $deptId = $createRes->json('data.id');

        // 2. Read Detail Department
        $showRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/departments/{$deptId}");

        $showRes->assertStatus(200);
        $showRes->assertJsonFragment([
            'name' => 'Divisi HRD & Legal',
            'projects_count' => 0,
        ]);

        // 3. Update Department
        $updateRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->putJson("/api/v1/departments/{$deptId}", [
                'name' => 'Divisi HRD, Legal & General Affairs',
                'code' => 'HR-GA',
            ]);

        $updateRes->assertStatus(200);
        $updateRes->assertJsonFragment([
            'name' => 'Divisi HRD, Legal & General Affairs',
            'code' => 'HR-GA',
        ]);

        // 4. List Departments
        $listRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/departments?search=HR-GA');

        $listRes->assertStatus(200);
        $this->assertCount(1, $listRes->json('data'));

        // 5. Delete Department
        $deleteRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/departments/{$deptId}");

        $deleteRes->assertStatus(200);
        $this->assertDatabaseMissing('departments', ['id' => $deptId]);
    }

    public function test_projects_and_subprojects_crud_via_rest_api(): void
    {
        // Create Department first
        $dept = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Divisi Infrastruktur',
            'code' => 'INFRA',
            'is_active' => true,
        ]);

        // 1. Create Parent Project
        $parentRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/projects', [
                'name' => 'Pembangunan Mall Megah',
                'code' => 'PRJ-MALL',
                'department_id' => $dept->id,
                'contract_amount' => 5000000000,
                'status' => 'active',
            ]);

        $parentRes->assertStatus(201);
        $parentId = $parentRes->json('data.id');
        $this->assertNull($parentRes->json('data.parent_id'));

        // 2. Create Sub-Project via dedicated route /projects/{id}/sub-projects
        $subRes1 = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson("/api/v1/projects/{$parentId}/sub-projects", [
                'name' => 'Sub Struktur Basement 1 & 2',
                'code' => 'SUB-BSMT',
                'contract_amount' => 1200000000,
                'status' => 'active',
            ]);

        $subRes1->assertStatus(201);
        $this->assertEquals($parentId, $subRes1->json('data.parent_id'));
        $subId = $subRes1->json('data.id');

        // 3. Create another Sub-Project via /sub-projects with parent_name auto-resolution
        $subRes2 = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/sub-projects', [
                'name' => 'Pekerjaan MEP & Kelistrikan',
                'code' => 'SUB-MEP',
                'parent_name' => 'Pembangunan Mall Megah',
                'contract_amount' => 800000000,
            ]);

        $subRes2->assertStatus(201);
        $this->assertEquals($parentId, $subRes2->json('data.parent_id'));

        // 4. Test Get Sub-Projects dedicated endpoint
        $subListRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/sub-projects?parent_id={$parentId}");

        $subListRes->assertStatus(200);
        $this->assertCount(2, $subListRes->json('data'));
        $this->assertTrue($subListRes->json('data.0.is_sub_project'));

        // 5. Test Filter Projects by type (parents_only vs subs_only)
        $parentOnlyRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/projects?type=parent');
        $parentOnlyRes->assertStatus(200);
        foreach ($parentOnlyRes->json('data') as $p) {
            $this->assertFalse($p['is_sub_project']);
        }

        $subOnlyRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/projects?type=sub');
        $subOnlyRes->assertStatus(200);
        foreach ($subOnlyRes->json('data') as $p) {
            $this->assertTrue($p['is_sub_project']);
        }

        // 6. Test Detail Project with Profit/Loss info
        $showRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/projects/{$parentId}");

        $showRes->assertStatus(200);
        $showRes->assertJsonFragment([
            'name' => 'Pembangunan Mall Megah',
            'sub_projects_count' => 2,
        ]);
        $this->assertArrayHasKey('net_profit', $showRes->json('data'));

        // 7. Test Update Project
        $updateRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->putJson("/api/v1/projects/{$subId}", [
                'name' => 'Sub Struktur Basement 1, 2, & Ground Floor',
            ]);

        $updateRes->assertStatus(200);
        $this->assertEquals('Sub Struktur Basement 1, 2, & Ground Floor', $updateRes->json('data.name'));

        // 8. Test Delete parent project fails while sub-projects exist
        $deleteParentFail = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/projects/{$parentId}");
        $deleteParentFail->assertStatus(422);

        // Delete sub-project first
        $deleteSub = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/projects/{$subId}");
        $deleteSub->assertStatus(200);
    }

    public function test_transactions_with_subprojects_and_journal_report(): void
    {
        $dept = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Divisi Kontraktor',
            'is_active' => true,
        ]);

        $parentProj = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Proyek Perumahan Harmoni',
            'department_id' => $dept->id,
            'status' => 'active',
        ]);

        $subProj = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Cluster Melati Blok A',
            'parent_id' => $parentProj->id,
            'department_id' => $dept->id,
            'status' => 'active',
        ]);

        $kas = Account::where('company_id', $this->company->id)->where('category', 'Kas & Bank')->first();
        $pendapatan = Account::where('company_id', $this->company->id)->where('category', 'Pendapatan')->first();

        // 1. Post transaction using sub_project_id
        $trxRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/transactions', [
                'date' => '2026-10-27',
                'type' => 'income',
                'debit_account_id' => $kas->id,
                'credit_account_id' => $pendapatan->id,
                'amount' => 15000000,
                'notes' => 'Pembayaran DP Cluster Melati Blok A',
                'department_id' => $dept->id,
                'sub_project_id' => $subProj->id,
            ]);

        $trxRes->assertStatus(201);
        $trxId = $trxRes->json('data.id');
        $this->assertEquals($subProj->id, $trxRes->json('data.project_id'));
        $this->assertEquals($parentProj->name, $trxRes->json('data.project.parent.name'));

        // 2. Query transactions filter by parent_id (rollup should include this sub-project)
        $listParentTrx = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/transactions?project_id={$parentProj->id}");
        $listParentTrx->assertStatus(200);
        $this->assertCount(1, $listParentTrx->json('data.data'));

        // 3. Query transactions filter specifically by sub_project_id
        $listSubTrx = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/transactions?sub_project_id={$subProj->id}");
        $listSubTrx->assertStatus(200);
        $this->assertCount(1, $listSubTrx->json('data.data'));

        // 4. Test Laporan Jurnal Umum via /reports/journal and alias /journals
        $journalRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/reports/journal?start_date=2026-10-01&end_date=2026-10-31&department_id={$dept->id}");

        $journalRes->assertStatus(200);
        $this->assertEquals(1, $journalRes->json('data.total_entries'));
        $this->assertEquals('Cluster Melati Blok A', $journalRes->json('data.entries.0.project_name'));
        $this->assertTrue($journalRes->json('data.entries.0.is_sub_project'));
        $this->assertEquals($parentProj->name, $journalRes->json('data.entries.0.project_parent_name'));

        // Alias /journals route
        $aliasJrnRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/journals?start_date=2026-10-01&end_date=2026-10-31&sub_project_id={$subProj->id}");
        $aliasJrnRes->assertStatus(200);
        $this->assertEquals(1, $aliasJrnRes->json('data.total_entries'));

        // 5. Test Delete Transaction
        $deleteTrx = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/transactions/{$trxId}");
        $deleteTrx->assertStatus(200);
        $this->assertDatabaseMissing('transactions', ['id' => $trxId]);
    }

    public function test_profit_and_loss_report_with_project_subproject_and_matrix_modes(): void
    {
        $dept = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Divisi Produksi',
            'is_active' => true,
        ]);

        $parentProj = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Proyek Pabrik Cikarang',
            'department_id' => $dept->id,
            'status' => 'active',
        ]);

        $subProj = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Gudang Logistik Cikarang',
            'parent_id' => $parentProj->id,
            'department_id' => $dept->id,
            'status' => 'active',
        ]);

        $kas = Account::where('company_id', $this->company->id)->where('category', 'Kas & Bank')->first();
        $pendapatan = Account::where('company_id', $this->company->id)->where('category', 'Pendapatan')->first();
        $beban = Account::where('company_id', $this->company->id)->where('category', 'Beban')->first();

        // 1. Catat Pendapatan di Sub-Proyek
        $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/transactions', [
                'date' => '2026-10-27',
                'type' => 'income',
                'debit_account_id' => $kas->id,
                'credit_account_id' => $pendapatan->id,
                'amount' => 50000000,
                'notes' => 'Termin 1 Gudang',
                'department_id' => $dept->id,
                'sub_project_id' => $subProj->id,
            ]);

        // 2. Catat Beban di Proyek Utama
        $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/transactions', [
                'date' => '2026-10-27',
                'type' => 'expense',
                'debit_account_id' => $beban->id,
                'credit_account_id' => $kas->id,
                'amount' => 10000000,
                'notes' => 'Beban Perizinan Pabrik',
                'department_id' => $dept->id,
                'project_id' => $parentProj->id,
            ]);

        // 1. Standard P&L filter by Parent Project (Konsolidasi: Pendapatan 50jt - Beban 10jt = 40jt)
        $plParentRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/reports/profit-loss?start_date=2026-10-01&end_date=2026-10-31&project_id={$parentProj->id}");

        $plParentRes->assertStatus(200);
        $this->assertEquals(50000000, $plParentRes->json('data.total_pendapatan'));
        $this->assertEquals(10000000, $plParentRes->json('data.total_beban_operasional'));
        $this->assertEquals(40000000, $plParentRes->json('data.laba_bersih'));

        // 2. Standard P&L filter spesifik Sub-Proyek (Hanya Pendapatan 50jt, Beban 0 = 50jt)
        $plSubRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson("/api/v1/reports/profit-loss?start_date=2026-10-01&end_date=2026-10-31&sub_project_id={$subProj->id}");

        $plSubRes->assertStatus(200);
        $this->assertEquals(50000000, $plSubRes->json('data.total_pendapatan'));
        $this->assertEquals(0, $plSubRes->json('data.total_beban_operasional'));
        $this->assertEquals(50000000, $plSubRes->json('data.laba_bersih'));

        // 3. Matrix / By Project Comparative mode
        $matrixRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/reports/profit-loss?start_date=2026-10-01&end_date=2026-10-31&view_mode=by_project&group_by=parent_project');

        $matrixRes->assertStatus(200);
        $this->assertEquals('by_project', $matrixRes->json('view_mode'));
        $this->assertArrayHasKey((string) $parentProj->id, $matrixRes->json('data.columns'));

        // 4. Mode all (Standard + Comparative Matrix)
        $allRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/reports/profit-loss?start_date=2026-10-01&end_date=2026-10-31&view_mode=all');

        $allRes->assertStatus(200);
        $this->assertArrayHasKey('standard', $allRes->json('data'));
        $this->assertArrayHasKey('comparative', $allRes->json('data'));
    }

    public function test_master_bundle_includes_parent_and_sub_projects(): void
    {
        $parent = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Project Alpha',
            'status' => 'active',
        ]);

        $sub = Project::create([
            'company_id' => $this->company->id,
            'name' => 'Sub Alpha 1',
            'parent_id' => $parent->id,
            'status' => 'active',
        ]);

        $res = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->getJson('/api/v1/master-bundle');

        $res->assertStatus(200);
        $this->assertArrayHasKey('parent_projects', $res->json('data'));
        $this->assertArrayHasKey('sub_projects', $res->json('data'));
        $this->assertTrue(collect($res->json('data.parent_projects'))->contains('name', 'Project Alpha'));
        $this->assertTrue(collect($res->json('data.sub_projects'))->contains('name', 'Sub Alpha 1'));
    }
}
