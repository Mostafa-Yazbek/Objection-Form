<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('complaint_forms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('form_number', 80)->unique();
            $table->string('first_name', 100);
            $table->string('family_name', 100);
            $table->string('father_name', 100);
            $table->string('mother_name', 150);
            $table->string('national_id', 50)->nullable();
            $table->string('identity_document_type', 30);
            $table->string('applicant_capacity', 30);
            $table->string('phone', 30);
            $table->string('current_address', 500);
            $table->string('property_number', 100);
            $table->string('property_type', 30);
            $table->string('ownership_share', 30);
            $table->text('objection_reason');
            $table->text('internal_classification')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('received_by')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamps();
            $table->index(['created_by', 'status']); }); }
    public function down(): void
    {
        Schema::dropIfExists('complaint_forms'); }
};
