<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')
                ->default('active')
                ->after('role_id');
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->string('status')
                ->default('active')
                ->after('stock');
        });
    }

    /**
     * Reverse migrations
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};