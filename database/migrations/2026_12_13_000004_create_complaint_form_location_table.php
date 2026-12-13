<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('complaint_form_location', function (Blueprint $table) {
            $table->uuid('complaint_form_id');
            $table->foreign('complaint_form_id')->references('id')->on('complaint_forms')->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->primary(['complaint_form_id', 'location_id']); }); }
    public function down(): void
    {
        Schema::dropIfExists('complaint_form_location'); }
};
