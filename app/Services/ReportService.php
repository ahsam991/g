<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Report figures from live queries. Consultants get only their own students, leads and applications;
 * revenue and consultant comparison are for staff who can see all finance.
 */
class ReportService
{
    public const REPORTS = [
        'students-by-type' => 'Students by type',
        'applications-by-status' => 'Applications by status',
        'enrolments-by-intake' => 'Enrolments by intake',
        'lead-sources' => 'Lead sources and conversion',
        'document-backlog' => 'Documents waiting for review',
        'revenue-by-month' => 'Revenue by month',
        'consultant-conversion' => 'Consultant conversion',
    ];

    private const ADMIN_ONLY = ['revenue-by-month', 'consultant-conversion'];

    /** @return array<string, string> the reports this user may see */
    public function available(User $user): array
    {
        $seesAll = $user->isAdmin() || $user->can('finance.view.all');

        return array_filter(self::REPORTS, fn ($key) => $seesAll || ! in_array($key, self::ADMIN_ONLY, true), ARRAY_FILTER_USE_KEY);
    }

    /** @return array{headings: array<int, string>, rows: array<int, array<int, string|int|float>>} */
    public function build(string $report, User $user): array
    {
        abort_unless(array_key_exists($report, $this->available($user)), 404);

        return match ($report) {
            'students-by-type' => $this->table(['Student type', 'Students'], Candidate::visibleTo($user)
                ->selectRaw("COALESCE(student_type, 'not set') as label, COUNT(*) as total")->groupBy('label')->orderByDesc('total')->get()
                ->map(fn ($r) => [ucfirst($r->label), (int) $r->total])),
            'applications-by-status' => $this->table(['Status', 'Applications'], $this->applications($user)
                ->selectRaw('status as label, COUNT(*) as total')->groupBy('status')->orderByDesc('total')->get()
                ->map(fn ($r) => [Application::STATUS_LABELS[$r->label] ?? $r->label, (int) $r->total])),
            'enrolments-by-intake' => $this->table(['Intake', 'Enrolments'], $this->applications($user)
                ->whereIn('status', ['enrolled', 'closed'])
                ->selectRaw("CONCAT(COALESCE(intake_month, '?'), ' ', COALESCE(intake_year, '')) as label, COUNT(*) as total")
                ->groupBy('label')->orderBy('label')->get()->map(fn ($r) => [trim($r->label), (int) $r->total])),
            'lead-sources' => $this->table(['Source', 'Leads', 'Converted', 'Conversion %'], Lead::visibleTo($user)
                ->leftJoin('lead_sources', 'lead_sources.id', '=', 'leads.lead_source_id')
                ->selectRaw("COALESCE(lead_sources.name, 'Unknown') as label, COUNT(*) as total, SUM(leads.converted_at IS NOT NULL) as converted")
                ->groupBy('label')->orderByDesc('total')->get()
                ->map(fn ($r) => [$r->label, (int) $r->total, (int) $r->converted, $r->total ? round($r->converted / $r->total * 100, 1) : 0])),
            'document-backlog' => $this->table(['Document', 'Waiting for review'], CandidateDocument::query()
                ->where('status', 'pending')
                ->whereIn('candidate_id', Candidate::visibleTo($user)->select('id'))
                ->join('document_types', 'document_types.id', '=', 'candidate_documents.document_type_id')
                ->selectRaw('document_types.name as label, COUNT(*) as total')->groupBy('label')->orderByDesc('total')->get()
                ->map(fn ($r) => [$r->label, (int) $r->total])),
            // Grouped by currency: pounds and dollars are never added together.
            'revenue-by-month' => $this->table(['Month', 'Currency', 'Payments received'], Payment::query()
                ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
                ->where('payments.paid_on', '>=', now()->subMonths(11)->startOfMonth())
                ->selectRaw("DATE_FORMAT(payments.paid_on, '%Y-%m') as label, invoices.currency as currency, SUM(payments.amount) as total")
                ->groupBy('label', 'currency')->orderBy('label')->orderBy('currency')->get()
                ->map(fn ($r) => [$r->label, $r->currency, number_format((float) $r->total, 2, '.', '')])),
            'consultant-conversion' => $this->table(['Consultant', 'Students', 'Applications', 'Enrolled', 'Enrolment %'], User::query()
                ->whereHas('role', fn ($q) => $q->where('slug', Role::CONSULTANT))->orderBy('name')->get()
                ->map(function (User $c) {
                    $students = Candidate::where('assigned_to', $c->id)->count();
                    $apps = Application::where('assigned_to', $c->id)->count();
                    $enrolled = Application::where('assigned_to', $c->id)->whereIn('status', ['enrolled', 'closed'])->count();

                    return [$c->name, $students, $apps, $enrolled, $apps ? round($enrolled / $apps * 100, 1) : 0];
                })),
        };
    }

    private function applications(User $user): Builder
    {
        return Application::query()->when(! $user->isAdmin(), fn ($q) => $q->where(fn ($w) => $w
            ->where('assigned_to', $user->id)
            ->orWhereHas('candidate', fn ($c) => $c->where('assigned_to', $user->id))));
    }

    private function table(array $headings, $rows): array
    {
        return ['headings' => $headings, 'rows' => collect($rows)->values()->all()];
    }
}
