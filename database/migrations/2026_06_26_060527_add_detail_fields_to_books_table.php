<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('publisher')->nullable()->after('author');
            $table->string('publication_year', 4)->nullable()->after('publisher');
            $table->string('language')->nullable()->after('publication_year');
            $table->string('physical_description')->nullable()->after('language');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['publisher', 'publication_year', 'language', 'physical_description']);
        });
    }
};
