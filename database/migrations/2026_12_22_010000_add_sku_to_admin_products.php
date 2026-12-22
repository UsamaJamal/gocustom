<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('admin_products', function (Blueprint $table) {
            $table->string('sku')->nullable()->after('sale_price');
        });
    }

    public function down()
    {
        Schema::table('admin_products', function (Blueprint $table) {
            $table->dropColumn('sku');
        });
    }
};
