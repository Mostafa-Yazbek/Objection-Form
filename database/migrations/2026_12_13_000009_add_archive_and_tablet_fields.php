<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('complaint_forms',function(Blueprint $table){
            $table->string('tablet_id',150)->nullable()->index();
            $table->timestamp('archived_at')->nullable()->index();
            $table->foreignId('archived_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('complaint_forms',function(Blueprint $table){
            $table->dropForeign(['archived_by']);
            $table->dropColumn(['tablet_id','archived_at','archived_by']);
        });
    }
};
