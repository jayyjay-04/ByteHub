<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('forum_posts', function (Blueprint $table) {
            $table->timestamp('last_activity_at')
                ->nullable()
                ->after('edited_at');

            $table->index('last_activity_at');
        });

        /*
        |--------------------------------------------------------------------------
        | Initialize Existing Posts
        |--------------------------------------------------------------------------
        |
        | Existing posts have no activity timestamp yet, so their original
        | creation time is used as their initial last activity time.
        |
        */

        DB::table('forum_posts')
            ->whereNull('last_activity_at')
            ->update([
                'last_activity_at' => DB::raw('created_at'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forum_posts', function (Blueprint $table) {
            $table->dropIndex([
                'last_activity_at',
            ]);

            $table->dropColumn('last_activity_at');
        });
    }
};
