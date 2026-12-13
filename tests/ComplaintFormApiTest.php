<?php
namespace Tests\Feature;
use App\Enums\UserRole;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
class ComplaintFormApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_data_entry_can_login_and_create_a_draft(): void
    {
        $user = User::factory()->create(['role' => UserRole::DATA_ENTRY, 'password' => Hash::make('secret-password'), 'is_active' => true]);
        $locations = Location::factory()->count(2)->create();
        $login = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'secret-password']);
        $token = $login->json('data.token');
        $response = $this->withToken($token)->postJson('/api/v1/complaint-forms', ['first_name' => 'أحمد', 'family_name' => 'محمد', 'father_name' => 'علي', 'mother_name' => 'فاطمة', 'national_id' => '123456', 'identity_document_type' => 'personal_id', 'applicant_capacity' => 'original', 'phone' => '0999999999', 'current_address' => 'دمشق', 'property_number' => '12/4', 'location_ids' => $locations->pluck('id')->all(), 'property_type' => 'residential', 'ownership_share' => 'full', 'objection_reason' => 'سبب الاعتراض']);
        $response->assertCreated()->assertJsonPath('success', true)->assertJsonPath('data.status', 'draft');
        $this->assertDatabaseHas('complaint_forms', ['first_name' => 'أحمد', 'created_by' => $user->id]);
    }
    public function test_data_entry_cannot_view_another_users_form(): void
    {
        $owner = User::factory()->create(['role' => UserRole::DATA_ENTRY]);
        $other = User::factory()->create(['role' => UserRole::DATA_ENTRY]);
        $form = \App\Models\ComplaintForm::factory()->create(['created_by' => $owner->id, 'received_by' => $owner->id]);
        $token = $other->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/complaint-forms/' . $form->id)->assertForbidden();
    }
    public function test_sync_endpoint_accepts_form_attachment_fingerprint_and_submission_in_one_request(): void
    {
        $user = User::factory()->create(['role' => UserRole::DATA_ENTRY]);
        $location = Location::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $response = $this->withToken($token)->post('/api/v1/complaint-forms/sync', [
            'first_name' => 'أحمد',
            'family_name' => 'محمد',
            'father_name' => 'علي',
            'mother_name' => 'فاطمة',
            'national_id' => '1234567890',
            'identity_document_type' => 'personal_id',
            'applicant_capacity' => 'original',
            'phone' => '0999999999',
            'current_address' => 'دمشق',
            'property_number' => '12/4',
            'location_ids' => [$location->id],
            'property_type' => 'residential',
            'ownership_share' => 'full',
            'objection_reason' => 'سبب الاعتراض',
            'submit' => '1',
            'attachments' => ['identity_document' => UploadedFile::fake()->create('identity.pdf', 100, 'application/pdf')],
            'fingerprint' => ['provider' => 'Siretel', 'device_serial' => 'DEVICE-1', 'template' => 'signed-template', 'quality' => '80', 'verification_status' => 'captured']
        ]);
        $response->assertCreated()->assertJsonPath('success', true)->assertJsonPath('data.form.status', 'submitted')->assertJsonPath('data.print_job', null);
        $this->assertDatabaseHas('attachments', ['type' => 'identity_document']);
        $this->assertDatabaseHas('fingerprint_captures', ['device_serial' => 'DEVICE-1']);
    }
    public function test_viewer_cannot_create_a_form(): void
    {
        $user = User::factory()->create(['role' => UserRole::VIEWER]);
        $token = $user->createToken('test')->plainTextToken;
        $this->withToken($token)->postJson('/api/v1/complaint-forms', [])->assertForbidden();
    }
    public function test_super_admin_can_read_archived_statistics(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
        $creator = User::factory()->create(['role' => UserRole::DATA_ENTRY]);
        $location = Location::factory()->create();
        $form = \App\Models\ComplaintForm::factory()->create(['created_by' => $creator->id, 'received_by' => $creator->id, 'status' => \App\Enums\ComplaintStatus::SUBMITTED, 'archived_at' => now(), 'archived_by' => $creator->id, 'tablet_id' => 'TAB-1', 'internal_classification' => ['reason_code' => 'low_resident_share']]);
        $form->locations()->attach($location->id);
        $token = $admin->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/admin/statistics')->assertOk()->assertJsonPath('data.forms', 1)->assertJsonPath('data.distinct_properties', 1)->assertJsonPath('data.by_tablet.0.tablet_id', 'TAB-1');
    }
}
