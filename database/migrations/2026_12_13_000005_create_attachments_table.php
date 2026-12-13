<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->uuid('complaint_form_id');
            $table->foreign('complaint_form_id')->references('id')->on('complaint_forms')->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('disk', 50);
            $table->string('path', 500);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->char('sha256', 64);
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
            $table->index(['complaint_form_id', 'type']); }); }
    public function down(): void
    {
        Schema::dropIfExists('attachments'); }
};
