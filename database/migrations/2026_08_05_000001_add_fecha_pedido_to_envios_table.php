<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('envios', 'fecha_pedido')) {
            return;
        }

        Schema::table('envios', function (Blueprint $table) {
            $table->date('fecha_pedido')->nullable()->after('fecha_envio');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('envios', 'fecha_pedido')) {
            return;
        }

        Schema::table('envios', function (Blueprint $table) {
            $table->dropColumn('fecha_pedido');
        });
    }
};
