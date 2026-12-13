<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'usage_duration')) {
                $table->string('usage_duration', 100)->nullable()->after('condition');
            }

            if (Schema::hasColumn('products', 'campus_location')) {
                $table->string('campus_location')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'usage_duration')) {
                $table->dropColumn('usage_duration');
            }

            if (Schema::hasColumn('products', 'campus_location')) {
                $table->string('campus_location')->nullable(false)->change();
            }
        });
    }
};