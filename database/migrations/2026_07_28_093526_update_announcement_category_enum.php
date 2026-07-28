<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE announcements
            MODIFY category ENUM(
                'important',
                'event',
                'meeting',
                'fees'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE announcements
            MODIFY category ENUM(
                'important',
                'event',
                'fees'
            ) NOT NULL
        ");
    }
};
