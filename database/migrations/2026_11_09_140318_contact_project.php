<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_project', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jiri_project_id')->constrained('jiri_project')->cascadeOnDelete();
            $table->foreignUuid('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->string('link_github')->nullable();
            $table->string('link_website')->nullable();
            $table->integer('note')->nullable();
            $table->string('comment')->nullable();

            $table->timestamps();

            $table->unique(['jiri_project_id', 'contact_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_project');
    }
};
