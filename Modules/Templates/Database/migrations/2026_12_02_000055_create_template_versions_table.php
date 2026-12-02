<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->string('version', 32);
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->json('manifest')->nullable();
            $table->json('schema')->nullable();
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unique(['template_id', 'version']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_versions');
    }
};
