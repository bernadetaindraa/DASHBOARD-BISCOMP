<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_period_documents', function (Blueprint $table) {
            $table->date('completed_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('project_period_documents', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });
    }
};
