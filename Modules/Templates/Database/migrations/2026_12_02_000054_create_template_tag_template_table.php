<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_tag_template', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_tag_id')->constrained('template_tags')->cascadeOnDelete();
            $table->unique(['template_id', 'template_tag_id'], 'uniq_tmpl_tag');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_tag_template');
    }
};
