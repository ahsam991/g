<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Commission;
use App\Models\Destination;
use App\Models\Invoice;
use App\Models\SalaryLog;
use App\Models\University;
use App\Models\User;
use App\Services\CommissionCalculator;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $consultant;

    private Candidate $candidate;

    private Application $application;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::factory()->admin()->create();
        $this->consultant = User::factory()->consultant()->create(['commission_rate' => 15, 'base_salary' => 1800]);
        $this->candidate = Candidate::factory()->create(['assigned_to' => $this->consultant->id]);
        $destination = Destination::create(['name' => 'United Kingdom']);
        $university = University::create(['name' => 'Coventry University', 'destination_id' => $destination->id]);
        $this->application = Application::create(['uid' => 'APP-2026-0001', 'candidate_id' => $this->candidate->id, 'university_id' => $university->id, 'assigned_to' => $this->consultant->id, 'status' => 'enrolled']);
    }

    private function recordCommission(float $amount = 2000): void
    {
        $this->actingAs($this->admin)->post(route('applications.commission.store', $this->application), ['university_commission' => $amount, 'currency' => 'GBP'])->assertRedirect();
    }

    // Commission ---------------------------------------------------------------

    public function test_commission_follows_the_plan_formula_and_copies_the_rate(): void
    {
        $this->assertSame(300.0, (new CommissionCalculator)->amount(2000, 15, 100));

        $this->recordCommission(2000);
        $commission = Commission::sole();
        $this->assertSame('300.00', $commission->amount);
        $this->assertSame('15.00', $commission->rate_percent);
        $this->assertSame('pending', $commission->status);

        // A later rate change must not alter the recorded commission.
        $this->consultant->update(['commission_rate' => 25]);
        $this->assertSame('300.00', $commission->fresh()->amount);
    }

    public function test_commission_is_refused_before_enrolment_and_twice(): void
    {
        $this->application->update(['status' => 'conditional_offer']);
        $this->actingAs($this->admin)->post(route('applications.commission.store', $this->application), ['university_commission' => 2000, 'currency' => 'GBP'])->assertSessionHasErrors('university_commission');

        $this->application->update(['status' => 'enrolled']);
        $this->recordCommission();
        $this->actingAs($this->admin)->post(route('applications.commission.store', $this->application), ['university_commission' => 2000, 'currency' => 'GBP'])->assertSessionHasErrors('university_commission');
        $this->assertDatabaseCount('commissions', 1);
    }

    public function test_consultants_cannot_record_or_approve_commission_and_see_only_their_own(): void
    {
        $this->actingAs($this->consultant)->post(route('applications.commission.store', $this->application), ['university_commission' => 9999, 'currency' => 'GBP'])->assertForbidden();
        $this->recordCommission();
        $this->actingAs($this->consultant)->post(route('finance.commissions.approve', Commission::sole()))->assertForbidden();

        $other = User::factory()->consultant()->create();
        $this->actingAs($other)->get(route('finance.commissions.index'))->assertOk()->assertDontSee('APP-2026-0001');
        $this->actingAs($this->consultant)->get(route('finance.commissions.index'))->assertOk()->assertSee('APP-2026-0001');
        $this->actingAs($this->consultant)->get(route('earnings'))->assertOk()->assertSee('300.00');
    }

    // Invoices -------------------------------------------------------------------

    private function createInvoice(): Invoice
    {
        $this->actingAs($this->admin)->post(route('finance.invoices.store'), [
            'candidate_id' => $this->candidate->id, 'issue_date' => now()->toDateString(), 'currency' => 'GBP',
            'items' => [
                ['description' => 'Application service fee', 'quantity' => 1, 'unit_price' => 250],
                ['description' => 'Document translation', 'quantity' => 2, 'unit_price' => 40],
                ['description' => '', 'quantity' => 1, 'unit_price' => ''],
            ],
        ])->assertRedirect();

        return Invoice::sole();
    }

    public function test_an_invoice_gets_a_number_and_a_correct_total(): void
    {
        $invoice = $this->createInvoice();

        $this->assertSame(sprintf('INV-%d-0001', now()->year), $invoice->number);
        $this->assertSame('330.00', $invoice->total);
        $this->assertCount(2, $invoice->items);
    }

    public function test_payments_update_the_balance_and_overpayment_is_refused(): void
    {
        $invoice = $this->createInvoice();

        $this->actingAs($this->admin)->post(route('finance.invoices.payments.store', $invoice), ['amount' => 100, 'paid_on' => now()->toDateString(), 'method' => 'bank_transfer'])->assertRedirect();
        $this->assertSame('part_paid', $invoice->fresh()->status);

        $this->actingAs($this->admin)->post(route('finance.invoices.payments.store', $invoice), ['amount' => 500, 'paid_on' => now()->toDateString(), 'method' => 'cash'])->assertSessionHasErrors('amount');

        $this->actingAs($this->admin)->post(route('finance.invoices.payments.store', $invoice), ['amount' => 230, 'paid_on' => now()->toDateString(), 'method' => 'card'])->assertRedirect();
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame(0.0, $invoice->fresh()->balance());
    }

    public function test_the_student_downloads_their_own_invoice_pdf_and_no_one_elses(): void
    {
        $invoice = $this->createInvoice();
        $student = User::factory()->student()->create(['candidate_id' => $this->candidate->id]);
        $otherStudent = User::factory()->student()->create(['candidate_id' => Candidate::factory()->create()->id]);

        $response = $this->actingAs($student)->get(route('portal.invoices.pdf', $invoice));
        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));

        // Another student's invoice is simply not found, and the staff finance screens stay closed to students.
        $this->actingAs($otherStudent)->get(route('portal.invoices.pdf', $invoice))->assertNotFound();
        $this->actingAs($student)->get(route('finance.invoices.pdf', $invoice))->assertForbidden();
        $this->actingAs($this->consultant)->get(route('finance.invoices.pdf', $invoice))->assertForbidden();
        $this->actingAs($student)->get(route('portal.invoices'))->assertOk()->assertSee($invoice->number);
    }

    // Payroll ----------------------------------------------------------------------

    public function test_commission_approved_after_the_pay_month_is_carried_to_a_later_payslip(): void
    {
        $this->recordCommission(2000);
        $this->actingAs($this->admin)->post(route('finance.commissions.approve', Commission::sole()))->assertRedirect();

        // An earlier month: the commission was approved after it ended, so it is not on that payslip.
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => '2020-01'])->assertRedirect();
        $earlier = SalaryLog::where('period', '2020-01')->first();
        $this->assertTrue($earlier === null || $earlier->commission_total === '0.00');
        $this->assertNull(Commission::sole()->fresh()->salary_log_id);
    }

    public function test_deductions_cannot_make_the_net_pay_negative(): void
    {
        $this->recordCommission(2000);
        $this->actingAs($this->admin)->post(route('finance.commissions.approve', Commission::sole()))->assertRedirect();
        $period = now()->format('Y-m');
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => $period])->assertRedirect();
        $log = SalaryLog::sole();

        $this->actingAs($this->admin)->put(route('finance.payroll.update', $log), ['deductions' => 999999])
            ->assertSessionHasErrors();
        $this->assertSame('0.00', $log->fresh()->deductions);
        $this->assertSame('2100.00', $log->fresh()->net);
    }

    public function test_commission_in_another_currency_is_kept_out_of_payroll(): void
    {
        $this->recordCommission(2000);
        $commission = Commission::sole();
        $commission->update(['currency' => 'USD', 'status' => 'approved', 'approved_at' => now()]);

        $period = now()->format('Y-m');
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => $period])->assertRedirect();

        $this->assertNull($commission->fresh()->salary_log_id);
    }

    public function test_payroll_adds_approved_commission_and_locks_once_paid(): void
    {
        $this->recordCommission(2000);
        $this->actingAs($this->admin)->post(route('finance.commissions.approve', Commission::sole()))->assertRedirect();

        // Approved today, so it belongs to this month's payroll.
        $period = now()->format('Y-m');
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => $period])->assertRedirect();
        $log = SalaryLog::sole();
        $this->assertSame('300.00', $log->commission_total);
        $this->assertSame('2100.00', $log->net);

        $this->actingAs($this->admin)->put(route('finance.payroll.update', $log), ['deductions' => 100])->assertRedirect();
        $this->assertSame('2000.00', $log->fresh()->net);

        $this->actingAs($this->admin)->post(route('finance.payroll.paid', $log))->assertRedirect();
        $this->assertSame('paid', Commission::sole()->status);

        $this->actingAs($this->admin)->put(route('finance.payroll.update', $log), ['deductions' => 0])->assertSessionHasErrors('deductions');
        $this->assertSame('2000.00', $log->fresh()->net);

        // Running the month again creates nothing new.
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => $period]);
        $this->assertDatabaseCount('salary_logs', 1);
    }

    public function test_a_consultant_sees_only_their_own_payslip(): void
    {
        $this->actingAs($this->admin)->post(route('finance.payroll.generate'), ['period' => now()->format('Y-m')]);
        $log = SalaryLog::sole();
        $other = User::factory()->consultant()->create();

        $this->actingAs($this->consultant)->get(route('finance.payroll.payslip', $log))->assertOk();
        $this->actingAs($other)->get(route('finance.payroll.payslip', $log))->assertForbidden();
        $this->actingAs($this->consultant)->get(route('finance.payroll.index'))->assertForbidden();
    }

    public function test_only_admins_change_pay_terms(): void
    {
        $this->actingAs($this->consultant)->put(route('finance.consultants.update', $this->consultant), ['commission_rate' => 90])->assertForbidden();
        $this->assertSame('15.00', $this->consultant->fresh()->commission_rate);

        $this->actingAs($this->admin)->put(route('finance.consultants.update', $this->consultant), ['commission_rate' => 20, 'base_salary' => 2000])->assertRedirect();
        $this->assertSame('20.00', $this->consultant->fresh()->commission_rate);
    }

    public function test_finance_pages_open_for_admin(): void
    {
        $invoice = $this->createInvoice();
        foreach ([route('finance.commissions.index'), route('finance.invoices.index'), route('finance.invoices.create'), route('finance.invoices.show', $invoice), route('finance.payroll.index'), route('finance.consultants.index'), route('applications.show', $this->application)] as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }
}
