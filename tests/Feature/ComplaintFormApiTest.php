<?php
namespace Tests\Feature;
use App\Enums\UserRole;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class ComplaintFormApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_data_entry_can_login_and_create_a_draft(): void
    {
        $user=User::factory()->create(['role'=>UserRole::DATA_ENTRY,'password'=>Hash::make('secret-password'),'is_active'=>true]);
        $locations=Location::factory()->count(2)->create();
        $login=$this->postJson('/api/v1/auth/login',['email'=>$user->email,'password'=>'secret-password']);
        $token=$login->json('data.token');
        $response=$this->withToken($token)->postJson('/api/v1/complaint-forms',['first_name'=>'أحمد','family_name'=>'محمد','father_name'=>'علي','mother_name'=>'فاطمة','national_id'=>'123456','identity_document_type'=>'personal_id','applicant_capacity'=>'original','phone'=>'0999999999','current_address'=>'دمشق','property_number'=>'12/4','location_ids'=>$locations->pluck('id')->all(),'property_type'=>'residential','ownership_share'=>'full','objection_reason'=>'سبب الاعتراض']);
        $response->assertCreated()->assertJsonPath('success',true)->assertJsonPath('data.status','draft');
        $this->assertDatabaseHas('complaint_forms',['first_name'=>'أحمد','created_by'=>$user->id]);
    }
    public function test_data_entry_cannot_view_another_users_form(): void
    {
        $owner=User::factory()->create(['role'=>UserRole::DATA_ENTRY]);
        $other=User::factory()->create(['role'=>UserRole::DATA_ENTRY]);
        $form=\App\Models\ComplaintForm::factory()->create(['created_by'=>$owner->id,'received_by'=>$owner->id]);
        $token=$other->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/complaint-forms/'.$form->id)->assertForbidden();
    }
}
