<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('admin_products', function (Blueprint $table) {
            $table->string('sample_kit_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('admin_products', function (Blueprint $table) {
            $table->dropColumn('sample_kit_image');
        });
    }
};
