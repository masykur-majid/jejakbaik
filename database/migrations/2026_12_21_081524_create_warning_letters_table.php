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
        Schema::create('warning_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('letter_number'); // Contoh: 421.5/254/SP1/SMK-Pry/XII/2025
            $table->string('type')->default('SP1'); // SP1, SP2, SP3
            $table->string('attachment')->default('3 lembar');
            $table->string('academic_year'); // Contoh: 2025/2026
            $table->date('issued_date'); // Tanggal terbit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warning_letters');
    }
};
