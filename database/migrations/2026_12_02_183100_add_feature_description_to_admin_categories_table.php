<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('admin_categories', 'feature_description')) {
            Schema::table('admin_categories', function (Blueprint $table) {
                $table->longText('feature_description')->nullable()->after('feature_title');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('admin_categories', 'feature_description')) {
            Schema::table('admin_categories', function (Blueprint $table) {
                $table->dropColumn('feature_description');
            });
        }
    }
};
