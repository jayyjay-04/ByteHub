<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('announcements', 'pinned')) {

            Schema::table('announcements', function (Blueprint $table) {

                $table->boolean('pinned')->default(false);

            });

        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('announcements', 'pinned')) {

            Schema::table('announcements', function (Blueprint $table) {

                $table->dropColumn('pinned');

            });

        }
    }
};
