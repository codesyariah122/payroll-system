<?php

namespace Tests\Feature;

use App\Exports\PayrollExport;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use App\Services\PayrollPdfService;
use App\Services\PayrollService;
use App\Support\PayrollPeriod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PayrollHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(Company $company): User
    {
        return User::factory()->create(['company_id' => $company->id, 'role' => 'admin']);
    }

    private function slip(Company $company, string $period, string $name, string $status, int $salary): Payroll
    {
        $employee = Employee::create([
            'company_id' => $company->id,
            'nip' => uniqid('EMP-'),
            'name' => $name,
            'email' => uniqid() . '@example.com',
            'join_date' => '2026-01-01',
            'basic_salary' => $salary,
            'status' => 'active',
        ]);

        return Payroll::create([
            'company_id' => $company->id,
            'employee_id' => $employee->id,
            'period' => $period,
            'take_home_pay' => $salary,
            'total_salary' => $salary,
            'email_status' => $status,
        ]);
    }

    public function test_history_groups_periods_chronologically_and_scopes_company_data(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $other = Company::create(['name' => 'Company B']);
        $this->slip($company, '21 September - 20 Oktober 2026', 'Ani', 'sent', 3000000);
        $this->slip($company, '21 September - 20 Oktober 2026', 'Budi', 'failed', 4000000);
        $this->slip($company, '21 Agustus - 20 September 2026', 'Cici', 'pending', 2000000);
        $this->slip($other, 'Rahasia Company B', 'Private Employee', 'sent', 99999999);

        $this->actingAs($this->admin($company))->get(route('admin.payroll-history.index'))
            ->assertOk()->assertSeeInOrder(['21 September - 20 Oktober 2026', '21 Agustus - 20 September 2026'])
            ->assertSee('Rp 7.000.000')->assertDontSee('Rahasia Company B')
            ->assertViewHas('summaries', fn($rows) => $rows->count() === 2
                && (int) $rows[0]->employee_count === 2 && (int) $rows[0]->sent_count === 1 && (int) $rows[0]->failed_count === 1);

        $this->get(route('admin.payroll-history.index', ['period' => 'Rahasia Company B']))
            ->assertRedirect(route('admin.payroll-history.index'))->assertSessionHas('error');
    }

    public function test_detail_filters_do_not_change_period_summary_or_leak_other_periods(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $match = $this->slip($company, 'Oktober 2026', 'Ani', 'sent', 3000000);
        $this->slip($company, 'Oktober 2026', 'Budi', 'failed', 4000000);
        $this->slip($company, 'September 2026', 'Ani', 'sent', 2000000);
        $this->actingAs($this->admin($company))->get(route('admin.payroll-history.index', [
            'period' => 'Oktober 2026',
            'search' => 'Ani',
            'status' => 'sent',
        ]))->assertOk()->assertSee('Rp 7.000.000')->assertDontSee('Budi')
            ->assertViewHas('payrolls', fn($rows) => $rows->total() === 1 && $rows->first()->id === $match->id);

        $this->get(route('admin.payroll-history.index', ['period' => 'Oktober 2026', 'search' => 'No match']))
            ->assertOk()->assertSee('Tidak ada slip yang sesuai');
    }

    public function test_period_export_contains_only_selected_company_and_period(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $other = Company::create(['name' => 'Company B']);
        $this->slip($company, 'Oktober 2026', 'Ani', 'sent', 3000000);
        $this->slip($company, 'September 2026', 'Budi', 'sent', 2000000);
        $this->slip($other, 'Oktober 2026', 'Private Employee', 'sent', 4000000);

        $rows = (new PayrollExport($company->id, 'Oktober 2026'))->collection();
        $this->assertCount(1, $rows);
        $this->assertContains('Ani', $rows->first());
        $this->assertCount(2, (new PayrollExport($company->id))->collection());
    }

    public function test_empty_history_and_role_access(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $this->get(route('admin.payroll-history.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['company_id' => $company->id, 'role' => 'employee']))
            ->get(route('admin.payroll-history.index'))->assertForbidden();
        $this->actingAs($this->admin($company))->get(route('admin.payroll-history.index'))
            ->assertOk()->assertSee('Belum ada riwayat payroll');
    }

    public function test_period_sort_uses_end_month_and_handles_year_boundaries(): void
    {
        $this->assertSame('2027-01-20', PayrollPeriod::sortKey('21 Desember 2026 - 20 Januari 2027'));
        $this->assertSame('2026-10-20', PayrollPeriod::sortKey('21 September - 20 Oktober 2026'));
        $this->assertSame('2026-09-01', PayrollPeriod::sortKey('September 2026'));
        $this->assertSame('2026-11-01', PayrollPeriod::sortKey('Periode khusus', '2026-11-01'));
    }

    public function test_history_and_export_reflect_database_changes_and_deletions(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $slip = $this->slip($company, 'September 2026', 'Ani', 'sent', 3000000);
        $remaining = $this->slip($company, 'September 2026', 'Budi', 'failed', 2000000);
        $this->actingAs($this->admin($company));
        $url = route('admin.payroll-history.index', ['period' => 'September 2026']);
        $this->get($url)->assertSee('Rp 5.000.000');

        // Raw DB changes must also appear: the history does not rely on observers or cached totals.
        DB::table('payrolls')->where('id', $slip->id)->update([
            'take_home_pay' => 4500000,
            'email_status' => 'pending',
        ]);
        $this->get($url)->assertOk()->assertSee('Rp 6.500.000')
            ->assertHeader('Cache-Control', 'max-age=0, no-store, private')
            ->assertViewHas('selected', fn($row) => (int) $row->sent_count === 0);
        $this->assertContains('4500000.00', (new PayrollExport($company->id, 'September 2026'))->collection()->first());

        $this->delete(route('admin.payrolls.destroy', $slip))->assertRedirect();
        $this->get($url)->assertOk()->assertDontSee('Ani')->assertSee('Rp 2.000.000')
            ->assertViewHas('selected', fn($row) => (int) $row->employee_count === 1);
        $this->delete(route('admin.payrolls.destroy', $remaining))->assertRedirect();
        $this->get($url)->assertRedirect(route('admin.payroll-history.index'))->assertSessionHas('error');
        $this->get(route('admin.payroll-history.index'))->assertSee('Belum ada riwayat payroll');
        $this->assertCount(0, (new PayrollExport($company->id, 'September 2026'))->collection());
    }

    public function test_edit_moves_slip_to_new_period_and_resets_delivery_status_for_revised_pdf(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $slip = $this->slip($company, 'September 2026', 'Ani', 'sent', 3000000);
        $slip->update(['email_sent_at' => now(), 'pdf_path' => 'old.pdf']);
        $this->mock(PayrollPdfService::class, function ($mock) {
            $mock->shouldReceive('generate')->once()->withArgs(
                fn($payroll) => $payroll->period === 'Oktober 2026' && (float) $payroll->take_home_pay === 4500000.0
                    && $payroll->email_status === 'pending'
            )->andReturn('revised.pdf');
        });
        $this->actingAs($this->admin($company))->put(route('admin.payrolls.update', $slip), [
            'employee_id' => $slip->employee_id,
            'period' => 'Oktober 2026',
            'basic_salary' => 4500000,
            'take_home_pay' => 4500000,
        ])->assertRedirect(route('admin.payrolls.index'))->assertSessionHasNoErrors();
        $slip->refresh();
        $this->assertSame('pending', $slip->email_status);
        $this->assertNull($slip->email_sent_at);
        $this->assertSame('revised.pdf', $slip->pdf_path);
        $this->get(route('admin.payroll-history.index'))->assertSee('Oktober 2026')->assertDontSee('September 2026');
        $this->get(route('admin.payroll-history.index', ['period' => 'Oktober 2026']))
            ->assertOk()->assertSee('Rp 4.500.000')->assertSee('Belum dikirim');
    }

    public function test_reimport_updates_history_without_duplicating_slips(): void
    {
        $company = Company::create(['name' => 'Company A']);
        $slip = $this->slip($company, 'September 2026', 'Ani', 'sent', 3000000);
        app(PayrollService::class)->createOrUpdatePayroll($slip->employee, [
            'period' => 'September 2026',
            'basic_salary' => 4000000,
            'take_home_pay' => 4000000,
        ]);
        $this->actingAs($this->admin($company))->get(route('admin.payroll-history.index', ['period' => 'September 2026']))
            ->assertOk()->assertSee('Rp 4.000.000')->assertSee('Belum dikirim')
            ->assertViewHas('selected', fn($row) => (int) $row->slip_count === 1 && (int) $row->sent_count === 0);
    }
}
