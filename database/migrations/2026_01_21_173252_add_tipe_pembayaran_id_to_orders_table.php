<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->foreignId('tipe_pembayaran_id')
              ->nullable()
              ->after('user_id')
              ->constrained('tipe_pembayarans')
              ->onDelete('restrict');
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropForeign(['tipe_pembayaran_id']);
        $table->dropColumn('tipe_pembayaran_id');
    });
}

};
