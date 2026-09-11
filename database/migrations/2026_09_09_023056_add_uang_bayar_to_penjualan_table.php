<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->decimal('uang_bayar', 15, 2)->nullable()->after('metode_pembayaran');
            $table->decimal('kembalian', 15, 2)->nullable()->after('uang_bayar');
        });
    }

    public function down()
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn(['uang_bayar', 'kembalian']);
        });
    }
};
