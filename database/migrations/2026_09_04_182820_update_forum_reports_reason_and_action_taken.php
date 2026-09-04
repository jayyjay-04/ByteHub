<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Update Report Reasons
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'harassment',
                'prohibited_content',
                'inappropriate',
                'hate_speech',
                'false_information',
                'other'
            ) NOT NULL
        ");

        /*
        |--------------------------------------------------------------------------
        | Convert Existing Old Reason
        |--------------------------------------------------------------------------
        |
        | Existing prohibited_content reports are converted to
        | inappropriate so they remain compatible with the new
        | report reason system.
        |
        */

        DB::table('forum_reports')
            ->where('reason', 'prohibited_content')
            ->update([
                'reason' => 'inappropriate',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Final Report Reasons
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'inappropriate',
                'harassment',
                'hate_speech',
                'false_information',
                'other'
            ) NOT NULL
        ");

        /*
        |--------------------------------------------------------------------------
        | Update Existing Action Taken Column
        |--------------------------------------------------------------------------
        |
        | action_taken already exists in the database, so we modify
        | its allowed values instead of attempting to create it again.
        |
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY action_taken ENUM(
                'no_action',
                'post_hidden',
                'post_deleted',
                'user_suspended'
            ) NOT NULL DEFAULT 'no_action'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Temporarily Allow New And Old Reasons
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'harassment',
                'prohibited_content',
                'inappropriate',
                'hate_speech',
                'false_information',
                'other'
            ) NOT NULL
        ");

        /*
        |--------------------------------------------------------------------------
        | Convert New Reasons Back
        |--------------------------------------------------------------------------
        */

        DB::table('forum_reports')
            ->where('reason', 'inappropriate')
            ->update([
                'reason' => 'prohibited_content',
            ]);

        DB::table('forum_reports')
            ->whereIn('reason', [
                'hate_speech',
                'false_information',
            ])
            ->update([
                'reason' => 'other',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Restore Original Reason Enum
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'harassment',
                'prohibited_content',
                'other'
            ) NOT NULL
        ");

        /*
        |--------------------------------------------------------------------------
        | Restore Action Taken
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY action_taken ENUM(
                'no_action',
                'post_hidden',
                'post_deleted',
                'user_suspended'
            ) NOT NULL DEFAULT 'no_action'
        ");
    }
};
