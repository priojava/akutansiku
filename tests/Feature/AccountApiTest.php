<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Company;
use App\Models\User;
use Database\Seeders\AccountingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountApiTest extends TestCase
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

    public function test_can_create_coa_account_via_api(): void
    {
        $response = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts', [
                'code' => '1-10999',
                'name' => 'Bank Syariah Operasional',
                'category' => 'Kas & Bank',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', '1-10999')
            ->assertJsonPath('data.name', 'Bank Syariah Operasional')
            ->assertJsonPath('data.category', 'Kas & Bank')
            ->assertJsonPath('data.type', 'Debit')
            ->assertJsonPath('data.is_active', true);

        $this->assertDatabaseHas('accounts', [
            'company_id' => $this->company->id,
            'code' => '1-10999',
            'name' => 'Bank Syariah Operasional',
            'type' => 'Debit',
        ]);
    }

    public function test_can_create_coa_account_with_prefix_and_auto_credit_type(): void
    {
        $response = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts', [
                'code_prefix' => '4-',
                'code_number' => '40999',
                'name' => 'Pendapatan Jasa Konsultasi',
                'category' => 'Pendapatan',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.code', '4-40999')
            ->assertJsonPath('data.type', 'Credit');
    }

    public function test_duplicate_coa_code_returns_422(): void
    {
        $existing = Account::where('company_id', $this->company->id)->firstOrFail();

        $response = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts', [
                'code' => $existing->code,
                'name' => 'Akun Duplikat',
                'category' => 'Kas & Bank',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_can_update_initial_balances_and_delete_coa_account(): void
    {
        $createRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts', [
                'code' => '1-10888',
                'name' => 'Kas Kecil Cabang',
                'category' => 'Kas & Bank',
            ]);

        $createRes->assertStatus(201);
        $accountId = $createRes->json('data.id');

        // Update initial balance
        $balanceRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts/initial-balances', [
                'conversion_date' => '2026-01-01',
                'balances' => [
                    [
                        'id' => $accountId,
                        'initial_debit' => 2500000,
                        'initial_credit' => 0,
                    ],
                ],
            ]);

        $balanceRes->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('accounts', [
            'id' => $accountId,
            'initial_debit' => 2500000,
            'initial_credit' => 0,
        ]);

        // Cannot delete while initial balance > 0
        $blockedDelete = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/accounts/{$accountId}");

        $blockedDelete->assertStatus(422)
            ->assertJsonPath('status', 'error');

        // Reset initial balance to 0
        $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts/initial-balances', [
                'conversion_date' => '2026-01-01',
                'balances' => [
                    [
                        'id' => $accountId,
                        'initial_debit' => 0,
                        'initial_credit' => 0,
                    ],
                ],
            ])->assertStatus(200);

        // Now delete succeeds
        $deleteRes = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->deleteJson("/api/v1/accounts/{$accountId}");

        $deleteRes->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('accounts', ['id' => $accountId]);
    }

    public function test_initial_balances_blocked_when_locked(): void
    {
        $this->company->update(['is_initial_balance_locked' => true]);
        $account = Account::where('company_id', $this->company->id)->firstOrFail();

        $res = $this->withHeader('X-Company-Id', (string) $this->company->id)
            ->postJson('/api/v1/accounts/initial-balances', [
                'conversion_date' => '2026-01-01',
                'balances' => [
                    [
                        'id' => $account->id,
                        'initial_debit' => 100000,
                        'initial_credit' => 0,
                    ],
                ],
            ]);

        $res->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }
}
