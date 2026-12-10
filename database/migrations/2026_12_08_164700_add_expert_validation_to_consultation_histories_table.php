<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('consultation_histories', function (Blueprint $table) {
            $table->string('expert_validation', 20)->default('pending')->after('reasoning_trace');
            $table->text('expert_notes')->nullable()->after('expert_validation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultation_histories', function (Blueprint $table) {
            $table->dropColumn(['expert_validation', 'expert_notes']);
        });
    }
};
