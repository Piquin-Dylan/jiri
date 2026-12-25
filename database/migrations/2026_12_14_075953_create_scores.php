<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('evaluator_id')->constrained('contact_jiri', 'id')->cascadeOnDelete();
            $table->foreignUuid('contact_project_id')->constrained('contact_project', 'id')->cascadeOnDelete();
            $table->decimal('score');
            $table->string('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
