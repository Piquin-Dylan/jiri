<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliberations', function (Blueprint $table) {
            $table->uuid('id');
            $table->foreignUuid('student_id')->unique()->constrained('contact_jiri', 'id')->cascadeOnDelete();
            $table->decimal('calculated_score')->nullable();
            $table->string('comment')->nullable();
            $table->decimal('score_deliberation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};
