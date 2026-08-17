<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meetings', function (Blueprint $table) {

            $table->enum('post_for', [
                'officer',
                'member',
                'all',
            ])->default('officer')->after('meeting_status');

            $table->time('end_time')
                ->nullable()
                ->after('meeting_time');

        });
    }

    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {

            $table->dropColumn([
                'post_for',
                'end_time',
            ]);

        });
    }
};
