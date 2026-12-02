<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_category_template', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_category_id')->constrained('template_categories')->cascadeOnDelete();
            $table->unique(['template_id', 'template_category_id'], 'uniq_tmpl_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_category_template');
    }
};
