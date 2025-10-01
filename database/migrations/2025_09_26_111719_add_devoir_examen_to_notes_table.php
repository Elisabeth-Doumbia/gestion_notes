<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->decimal('note_devoir', 5, 2)->nullable()->after('matiere_id'); // note sur 20
            $table->decimal('note_examen', 5, 2)->nullable()->after('note_devoir'); // note sur 20
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['note_devoir', 'note_examen']);
        });
    }
};

