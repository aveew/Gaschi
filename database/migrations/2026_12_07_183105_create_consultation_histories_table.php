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
        Schema::create('consultation_histories', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
            $table->string('user_nim')->index();
            $table->jsonb('facts_input');
            $table->foreignId('recommendation_id')->nullable()->constrained()->nullOnDelete();
            $table->float('final_cf')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_histories');
    }
};
