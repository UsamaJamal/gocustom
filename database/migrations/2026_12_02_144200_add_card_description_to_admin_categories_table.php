<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('admin_categories', 'card_description')) {
            Schema::table('admin_categories', function (Blueprint $table) {
                $table->text('card_description')->nullable()->after('description');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('admin_categories', 'card_description')) {
            Schema::table('admin_categories', function (Blueprint $table) {
                $table->dropColumn('card_description');
            });
        }
    }
};
