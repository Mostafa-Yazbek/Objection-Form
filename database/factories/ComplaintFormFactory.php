<?php
namespace Database\Factories;
use App\Enums\ApplicantCapacity;
use App\Enums\ComplaintStatus;
use App\Enums\DocumentType;
use App\Enums\OwnershipShare;
use App\Enums\PropertyType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class ComplaintFormFactory extends Factory
{
    public function definition(): array { $user=User::factory()->create(); return ['form_number'=>now()->format('YmdHis').'-'.$this->faker->unique()->numerify('######'),'first_name'=>$this->faker->firstName(),'family_name'=>$this->faker->lastName(),'father_name'=>$this->faker->firstNameMale(),'mother_name'=>$this->faker->firstNameFemale(),'national_id'=>$this->faker->numerify('##########'),'identity_document_type'=>DocumentType::PERSONAL_ID,'applicant_capacity'=>ApplicantCapacity::ORIGINAL,'phone'=>$this->faker->numerify('09########'),'current_address'=>$this->faker->address(),'property_number'=>$this->faker->numerify('##/##'),'property_type'=>PropertyType::RESIDENTIAL,'ownership_share'=>OwnershipShare::FULL,'objection_reason'=>$this->faker->sentence(),'status'=>ComplaintStatus::DRAFT,'created_by'=>$user->id,'received_by'=>$user->id]; }
}
