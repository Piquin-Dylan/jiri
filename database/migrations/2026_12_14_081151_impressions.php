<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('impressions', function (Blueprint $table) {
            $table->uuid('id');
            $table->foreignUuid('student_id')->constrained('contact_jiri')->cascadeOnDelete();
            $table->foreignUuid('evaluator_id')->constrained('contact_jiri')->cascadeOnDelete();
            $table->decimal('score');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impressions');
    }
};
