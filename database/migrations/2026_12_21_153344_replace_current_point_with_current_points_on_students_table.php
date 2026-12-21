<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('current_point');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('current_points', 'current_point');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('current_point', 'current_points');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->integer('current_point')->default(150);
        });

        DB::table('students')->update([
            'current_point' => DB::raw('current_points'),
        ]);
    }
};
