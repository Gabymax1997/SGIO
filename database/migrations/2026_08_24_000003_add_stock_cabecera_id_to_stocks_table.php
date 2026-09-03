<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('stocks', 'id_stock_cabecera')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->unsignedBigInteger('id_stock_cabecera')->nullable()->index()->after('stock_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stocks', 'id_stock_cabecera')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->dropColumn('id_stock_cabecera');
            });
        }
    }
};
