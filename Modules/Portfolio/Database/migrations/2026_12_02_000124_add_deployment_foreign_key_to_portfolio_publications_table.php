<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_publications', function (Blueprint $table) {
            $table->foreign('deployment_id')
                ->references('id')
                ->on('deployments')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_publications', function (Blueprint $table) {
            $table->dropForeign(['deployment_id']);
        });
    }
};
