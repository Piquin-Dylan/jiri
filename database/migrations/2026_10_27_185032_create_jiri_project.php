<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jiri_project', function (Blueprint $table) {
            $table->uuid('id ');
            $table->foreignUuid('jiri_id')->nullable()->constrained('jiris')->cascadeOnDelete();
            $table->foreignUuid('project_id')->nullable()->constrained('projects')->cascadeOnDelete();
            $table->unique(['jiri_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jiri_project');
    }
};
