<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // ERD mencantumkan extracted_text pada Question; ProcessPdfJob juga
            // mengisinya. Kolom ini menyimpan konteks materi sumber soal.
            if (!Schema::hasColumn('questions', 'extracted_text')) {
                $table->text('extracted_text')->nullable()->after('ideal_answer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (Schema::hasColumn('questions', 'extracted_text')) {
                $table->dropColumn('extracted_text');
            }
        });
    }
};
