<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('fingerprint_captures', function (Blueprint $table) {
            $table->id();
            $table->uuid('complaint_form_id');
            $table->foreign('complaint_form_id')->references('id')->on('complaint_forms')->cascadeOnDelete();
            $table->string('provider', 100);
            $table->string('device_serial', 150);
            $table->text('template');
            $table->unsignedTinyInteger('quality');
            $table->string('verification_status', 30);
            $table->foreignId('captured_by')->constrained('users');
            $table->timestamp('captured_at');
            $table->timestamps();
            $table->index(['complaint_form_id', 'verification_status']); }); }
    public function down(): void
    {
        Schema::dropIfExists('fingerprint_captures'); }
};
