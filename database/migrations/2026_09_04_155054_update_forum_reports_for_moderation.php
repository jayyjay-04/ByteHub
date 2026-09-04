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
        /*
         * Add the action_taken column first so existing
         * moderation records can be converted safely.
         */
        Schema::table('forum_reports', function (Blueprint $table) {
            $table->enum('action_taken', [
                'no_action',
                'post_hidden',
                'post_deleted',
                'user_suspended',
            ])
                ->default('no_action')
                ->after('status');
        });

        /*
         * Convert existing moderation statuses into
         * the new report-status/action-taken structure.
         */
        DB::table('forum_reports')
            ->where('status', 'hidden')
            ->update([
                'status' => 'resolved',
                'action_taken' => 'post_hidden',
            ]);

        DB::table('forum_reports')
            ->where('status', 'deleted')
            ->update([
                'status' => 'resolved',
                'action_taken' => 'post_deleted',
            ]);

        DB::table('forum_reports')
            ->where('status', 'resolved')
            ->update([
                'status' => 'resolved',
                'action_taken' => 'no_action',
            ]);

        DB::table('forum_reports')
            ->where('status', 'pending')
            ->update([
                'status' => 'pending',
                'action_taken' => 'no_action',
            ]);

        /*
         * Replace the old enum values with the new
         * adviser-required report statuses.
         */
        DB::statement("
            ALTER TABLE forum_reports
            MODIFY status ENUM(
                'pending',
                'resolved',
                'dismissed'
            )
            NOT NULL DEFAULT 'pending'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
         * Restore the original status values based on
         * the recorded action.
         */
        DB::table('forum_reports')
            ->where('status', 'resolved')
            ->where('action_taken', 'post_hidden')
            ->update([
                'status' => 'hidden',
            ]);

        DB::table('forum_reports')
            ->where('status', 'resolved')
            ->where('action_taken', 'post_deleted')
            ->update([
                'status' => 'deleted',
            ]);

        DB::table('forum_reports')
            ->where('status', 'resolved')
            ->where('action_taken', 'no_action')
            ->update([
                'status' => 'resolved',
            ]);

        DB::table('forum_reports')
            ->where('status', 'dismissed')
            ->update([
                'status' => 'resolved',
            ]);

        /*
         * Restore the original status enum.
         */
        DB::statement("
            ALTER TABLE forum_reports
            MODIFY status ENUM(
                'pending',
                'hidden',
                'deleted',
                'resolved'
            )
            NOT NULL DEFAULT 'pending'
        ");

        /*
         * Remove the new action_taken column.
         */
        Schema::table('forum_reports', function (Blueprint $table) {
            $table->dropColumn('action_taken');
        });
    }
};
