<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveNoteFromNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->dropColumn('note');
    });
}

public function down(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->decimal('note', 5, 2)->default(0);
    });
}

}
    