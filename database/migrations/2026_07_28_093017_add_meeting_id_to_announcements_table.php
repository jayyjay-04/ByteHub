<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {

            $table->foreignId('meeting_id')
                ->nullable()
                ->after('category')
                ->constrained()
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {

            $table->dropConstrainedForeignId('meeting_id');

        });
    }
};
