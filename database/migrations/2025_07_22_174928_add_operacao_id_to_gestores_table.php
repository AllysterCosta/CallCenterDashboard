<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
{
    Schema::table('gestores', function (Blueprint $table) {
        $table->unsignedBigInteger('operacao_id')->nullable()->after('id');

        $table->foreign('operacao_id')
              ->references('id')
              ->on('operacoes')
              ->onDelete('set null');
    });
}

public function down()
{
    Schema::table('gestores', function (Blueprint $table) {
        $table->dropForeign(['operacao_id']);
        $table->dropColumn('operacao_id');
    });
}
};
