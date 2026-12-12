<?php

namespace Tests\Feature;

use App\Models\BackupLog;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DataRequest;
use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\User;
use App\Services\BackupCipher;
use App\Services\BackupService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class ReportsGdprBackupTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $consultant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('private');
        $this->admin = User::factory()->admin()->create();
        $this->consultant = User::factory()->consultant()->create();
    }

    // Reports ------------------------------------------------------------------

    public function test_reports_show_live_figures_and_consultants_see_only_their_own(): void
    {
        Candidate::factory()->count(2)->create(['student_type' => 'home', 'assigned_to' => $this->consultant->id]);
        Candidate::factory()->count(3)->create(['student_type' => 'international']);

        $this->actingAs($this->admin)->get(route('reports.index'))->assertOk()
            ->assertSee('Students by type')->assertSee('Revenue by month')->assertSeeInOrder(['International', '3']);

        $this->actingAs($this->consultant)->get(route('reports.index'))->assertOk()
            ->assertSee('Home')->assertDontSee('International')->assertDontSee('Revenue by month');
    }

    public function test_admins_export_csv_and_excel_and_consultants_cannot_export(): void
    {
        Candidate::factory()->create(['student_type' => 'home']);

        $csv = $this->actingAs($this->admin)->get(route('reports.export', ['students-by-type', 'csv']));
        $csv->assertOk();
        $this->assertStringContainsString('students-by-type', $csv->headers->get('Content-Disposition'));

        $this->actingAs($this->admin)->get(route('reports.export', ['students-by-type', 'xlsx']))->assertOk();
        $this->actingAs($this->consultant)->get(route('reports.export', ['students-by-type', 'csv']))->assertForbidden();
        $this->actingAs($this->consultant)->get('/reports/revenue-by-month.csv')->assertForbidden();
    }

    // GDPR -----------------------------------------------------------------------

    private function studentWithDocument(): array
    {
        $candidate = Candidate::factory()->create(['first_name' => 'Nadia', 'passport_number' => 'BX123456', 'phone' => '+880111']);
        $student = User::factory()->student()->create(['candidate_id' => $candidate->id]);
        $candidate->update(['portal_user_id' => $student->id]);
        $type = DocumentType::create(['name' => 'Passport', 'slug' => 'passport', 'max_size_kb' => 10240, 'sort_order' => 1, 'active' => true, 'applies_to' => 'both']);
        Storage::disk('private')->put('candidates/x/passport.pdf', 'PDFDATA');
        CandidateDocument::create(['uuid' => (string) str()->uuid(), 'candidate_id' => $candidate->id, 'document_type_id' => $type->id, 'file_name' => 'GC_passport_v1.pdf', 'file_path' => 'candidates/x/passport.pdf', 'file_size' => 7, 'mime_type' => 'application/pdf', 'status' => 'verified', 'version' => 1, 'created_by' => $this->admin->id]);

        return [$candidate, $student];
    }

    public function test_a_student_downloads_their_data_as_a_zip_with_their_documents(): void
    {
        [$candidate, $student] = $this->studentWithDocument();

        $response = $this->actingAs($student)->get(route('portal.privacy.download'));
        $response->assertOk();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($response->baseResponse->getFile()->getPathname()) === true);
        $json = json_decode($zip->getFromName('my-data.json'), true);
        $this->assertSame('Nadia', $json['student']['first_name']);
        $this->assertSame('PDFDATA', $zip->getFromName('documents/GC_passport_v1.pdf'));
        $zip->close();
    }

    public function test_an_approved_erasure_anonymises_the_student_and_keeps_invoices(): void
    {
        [$candidate, $student] = $this->studentWithDocument();
        $invoice = Invoice::create(['number' => 'INV-2026-0001', 'candidate_id' => $candidate->id, 'issue_date' => now(), 'currency' => 'GBP', 'total' => 100]);

        $this->actingAs($student)->post(route('portal.privacy.erasure'), ['reason' => 'I am not studying abroad now.'])->assertRedirect();
        $request = DataRequest::sole();

        $this->actingAs($this->consultant)->post(route('admin.data-requests.approve', $request))->assertForbidden();
        $this->confirmed($this->admin)->post(route('admin.data-requests.approve', $request))->assertRedirect();

        $candidate->refresh();
        $this->assertSame('Erased', $candidate->first_name);
        $this->assertNull($candidate->passport_number);
        $this->assertNull($candidate->phone);
        $this->assertDatabaseCount('candidate_documents', 0);
        Storage::disk('private')->assertMissing('candidates/x/passport.pdf');
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'candidate_id' => $candidate->id]);
        $this->assertSame('suspended', $student->fresh()->status);
        $this->assertSame('completed', $request->fresh()->status);
    }

    public function test_only_admins_can_export_a_students_data_from_the_crm(): void
    {
        [$candidate] = $this->studentWithDocument();
        $candidate->update(['assigned_to' => $this->consultant->id]);

        $this->actingAs($this->consultant)->get(route('candidates.gdpr-export', $candidate))->assertForbidden();
        $this->confirmed($this->admin)->get(route('candidates.gdpr-export', $candidate))->assertOk();
    }

    // Backups ----------------------------------------------------------------------

    public function test_the_backup_command_writes_a_compressed_sql_dump(): void
    {
        $this->artisan('backup:run')->assertSuccessful();

        $log = BackupLog::sole();
        $this->assertSame('ok', $log->status);
        Storage::disk('private')->assertExists($log->file);
        $sql = $this->decryptedBackupSql($log->file);
        $this->assertStringContainsString('CREATE TABLE `users`', $sql);
        $this->assertStringContainsString('INSERT INTO `users`', $sql);
        $this->assertGreaterThan(20, $log->tables);
    }

    public function test_old_backups_are_pruned(): void
    {
        foreach (range(1, BackupService::KEEP + 3) as $i) {
            Storage::disk('private')->put("backups/old-{$i}.sql.gz", 'x');
            BackupLog::create(['file' => "backups/old-{$i}.sql.gz", 'size_bytes' => 1, 'tables' => 1, 'status' => 'ok']);
        }

        app(BackupService::class)->prune();

        $this->assertSame(BackupService::KEEP, BackupLog::count());
        Storage::disk('private')->assertMissing('backups/old-1.sql.gz');
        Storage::disk('private')->assertExists('backups/old-'.(BackupService::KEEP + 3).'.sql.gz');
    }

    public function test_only_admins_see_and_download_backups(): void
    {
        $this->artisan('backup:run');
        $log = BackupLog::sole();

        $this->actingAs($this->consultant)->get(route('admin.backups.index'))->assertForbidden();
        $this->actingAs($this->consultant)->get(route('admin.backups.download', $log))->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.backups.index'))->assertOk();
        $this->confirmed($this->admin)->get(route('admin.backups.download', $log))->assertOk();
    }

    /** Decrypts a stored backup and returns its SQL text, for content checks. */
    private function decryptedBackupSql(string $file): string
    {
        $encrypted = Storage::disk('private')->path($file);
        $dir = storage_path('framework/testing');
        @mkdir($dir, 0775, true);
        $gz = $dir.'/backup-check-'.bin2hex(random_bytes(4)).'.sql.gz';
        app(BackupCipher::class)->decryptFile($encrypted, $gz);
        $sql = gzdecode(file_get_contents($gz));
        @unlink($gz);

        return $sql;
    }
}
