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
        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'inappropriate',
                'harassment',
                'hate_speech',
                'false_information',
                'other'
            )
            NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
         * Convert newer reason values back to
         * the original prohibited_content category
         * before restoring the original enum.
         */
        DB::table('forum_reports')
            ->whereIn('reason', [
                'inappropriate',
                'hate_speech',
                'false_information',
            ])
            ->update([
                'reason' => 'prohibited_content',
            ]);

        DB::statement("
            ALTER TABLE forum_reports
            MODIFY reason ENUM(
                'spam',
                'harassment',
                'prohibited_content',
                'other'
            )
            NOT NULL
        ");
    }
};
