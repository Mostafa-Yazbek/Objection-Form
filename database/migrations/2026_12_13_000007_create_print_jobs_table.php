<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('print_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('complaint_form_id');
            $table->foreign('complaint_form_id')->references('id')->on('complaint_forms')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users');
            $table->unsignedTinyInteger('copies');
            $table->string('status', 30)->index();
            $table->char('printable_hash', 64);
            $table->text('failure_reason')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamps(); }); }
    public function down(): void
    {
        Schema::dropIfExists('print_jobs'); }
};
