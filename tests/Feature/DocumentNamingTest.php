<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Models\DocumentVersion;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentNamingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Candidate $candidate;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('private');

        $this->admin = User::factory()->admin()->create();
        $this->candidate = Candidate::factory()->create(['student_type' => 'home']);
    }

    private function field(array $overrides = []): DocumentType
    {
        return DocumentType::create(array_merge([
            'name' => 'Passport',
            'slug' => 'passport',
            'applies_to' => 'both',
            'is_required' => true,
            'max_size_kb' => 10240,
            'allowed_mimes' => 'pdf,jpg,png',
            'sort_order' => 1,
            'active' => true,
        ], $overrides));
    }

    private function upload(DocumentType $type, UploadedFile $file)
    {
        return $this->actingAs($this->admin)->post(route('admin.documents.store', $this->candidate), [
            'document_type_id' => $type->id,
            'files' => [$file],
        ]);
    }

    public function test_an_upload_is_stored_under_the_student_id_field_version_and_time(): void
    {
        $type = $this->field();

        $this->upload($type, UploadedFile::fake()->create('my scan.pdf', 50, 'application/pdf'))->assertRedirect();

        $doc = CandidateDocument::sole();
        $this->assertMatchesRegularExpression(
            '/^'.preg_quote($this->candidate->uid, '/').'_passport_v1_\d{8}-\d{6}\.pdf$/',
            $doc->file_name
        );
        $this->assertSame('my scan.pdf', $doc->original_name);
        $this->assertStringStartsWith("candidates/{$this->candidate->uid}/passport/", $doc->file_path);
        Storage::disk('private')->assertExists($doc->file_path);
    }

    public function test_a_second_upload_becomes_v2_and_keeps_v1_in_history(): void
    {
        $type = $this->field();
        $this->upload($type, UploadedFile::fake()->create('a.pdf', 50, 'application/pdf'));
        $this->upload($type, UploadedFile::fake()->create('b.pdf', 50, 'application/pdf'));

        $doc = CandidateDocument::sole();
        $this->assertSame(2, $doc->version);
        $this->assertMatchesRegularExpression('/_passport_v2_/', $doc->file_name);

        $old = DocumentVersion::sole();
        $this->assertMatchesRegularExpression('/_passport_v1_/', $old->file_name);
        Storage::disk('private')->assertExists($old->file_path);
    }

    public function test_the_field_name_uses_underscores_not_hyphens(): void
    {
        $type = $this->field(['name' => 'Academic transcript', 'slug' => 'academic-transcript']);

        $this->upload($type, UploadedFile::fake()->create('t.pdf', 50, 'application/pdf'));

        $this->assertMatchesRegularExpression('/_academic_transcript_v1_/', CandidateDocument::sole()->file_name);
    }

    public function test_a_file_over_the_fields_size_limit_is_refused(): void
    {
        $type = $this->field(['max_size_kb' => 100]);

        $this->upload($type, UploadedFile::fake()->create('big.pdf', 200, 'application/pdf'))
            ->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('candidate_documents', 0);
    }

    public function test_a_file_type_the_field_does_not_accept_is_refused(): void
    {
        $type = $this->field(['allowed_mimes' => 'jpg,png']);

        $this->upload($type, UploadedFile::fake()->create('scan.pdf', 50, 'application/pdf'))
            ->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('candidate_documents', 0);
    }

    public function test_an_international_only_field_is_refused_for_a_home_student(): void
    {
        $type = $this->field(['applies_to' => 'international']);

        $this->upload($type, UploadedFile::fake()->create('visa.pdf', 50, 'application/pdf'))
            ->assertSessionHasErrors('document_type_id');

        $this->assertDatabaseCount('candidate_documents', 0);
    }

    public function test_a_php_file_renamed_to_pdf_is_refused(): void
    {
        $type = $this->field();
        // A real temporary file, so the type is detected from its content, not from the name.
        $path = tempnam(sys_get_temp_dir(), 'gc');
        file_put_contents($path, '<?php echo "owned"; ?>');
        $fake = new UploadedFile($path, 'passport.pdf', 'application/pdf', null, true);

        $this->upload($type, $fake)->assertSessionHasErrors('files.0');

        $this->assertDatabaseCount('candidate_documents', 0);
    }

    public function test_the_download_name_is_the_renamed_file(): void
    {
        $type = $this->field();
        $this->upload($type, UploadedFile::fake()->create('my scan.pdf', 50, 'application/pdf'));
        $doc = CandidateDocument::sole();

        $response = $this->actingAs($this->admin)->get(route('admin.documents.download', $doc));

        $response->assertOk();
        $this->assertStringContainsString($doc->file_name, $response->headers->get('Content-Disposition'));
    }

    public function test_the_field_name_cannot_change_once_a_file_exists(): void
    {
        $type = $this->field();
        $this->upload($type, UploadedFile::fake()->create('a.pdf', 50, 'application/pdf'));

        $this->expectException(\DomainException::class);
        $type->fresh()->update(['slug' => 'travel-document']);
    }

    public function test_an_admin_can_add_a_document_field_from_the_settings_screen(): void
    {
        $this->actingAs($this->admin)->post(route('admin.document-types.store'), [
            'name' => 'Utility bill',
            'applies_to' => 'home',
            'max_size_kb' => 2048,
            'allowed_mimes' => 'PDF, JPG',
            'sort_order' => 20,
            'is_required' => '1',
            'active' => '1',
        ])->assertRedirect(route('admin.document-types.index'));

        $type = DocumentType::where('slug', 'utility-bill')->firstOrFail();
        $this->assertSame('utility_bill', $type->fieldName());
        $this->assertSame(['pdf', 'jpg'], $type->allowedMimesArray());
        $this->assertTrue($type->is_required);
    }

    public function test_consultants_cannot_manage_document_fields(): void
    {
        $consultant = User::factory()->consultant()->create();

        $this->actingAs($consultant)->get(route('admin.document-types.index'))->assertForbidden();
        $this->actingAs($consultant)->post(route('admin.document-types.store'), ['name' => 'X'])->assertForbidden();
    }
}
