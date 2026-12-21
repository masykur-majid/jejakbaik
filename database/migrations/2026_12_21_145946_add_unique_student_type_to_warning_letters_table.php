<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('warning_letters', function (Blueprint $table) {
            $table->unique(
                ['student_id', 'type'],
                'warning_letters_student_type_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('warning_letters', function (Blueprint $table) {
            $table->dropUnique('warning_letters_student_type_unique');
        });
    }
};
