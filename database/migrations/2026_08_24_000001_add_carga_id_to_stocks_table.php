<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('stocks', 'carga_id')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->uuid('carga_id')->nullable()->index()->after('stock_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stocks', 'carga_id')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->dropColumn('carga_id');
            });
        }
    }
};
