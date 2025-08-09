<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('metas', function (Blueprint $table) {
            // Campos que queremos adicionar (verifique se não existem)
            if (!Schema::hasColumn('metas', 'indicador')) {
                $table->string('indicador')->after('operador_id');
            }
            if (!Schema::hasColumn('metas', 'basica')) {
                $table->decimal('basica', 8, 2)->nullable()->after('indicador');
            }
            if (!Schema::hasColumn('metas', 'meta')) {
                $table->decimal('meta', 8, 2)->nullable()->after('basica');
            }
            if (!Schema::hasColumn('metas', 'super')) {
                $table->decimal('super', 8, 2)->nullable()->after('meta');
            }
        });
    }

    public function down(): void
    {
        Schema::table('metas', function (Blueprint $table) {
            $table->dropColumn(['indicador', 'basica', 'meta', 'super']);
        });
    }
};
