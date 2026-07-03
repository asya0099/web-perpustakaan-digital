<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // publication_year pakai raw SQL karena Doctrine DBAL tidak
        // mengenal tipe kolom MySQL "YEAR"
        DB::statement('ALTER TABLE books MODIFY publication_year YEAR NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE books MODIFY publication_year YEAR NOT NULL');
    }
};