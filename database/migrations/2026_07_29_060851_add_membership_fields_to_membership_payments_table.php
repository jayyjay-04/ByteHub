<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->unsignedTinyInteger('membership_duration')
                ->nullable()
                ->after('amount');

            $table->date('membership_started_at')
                ->nullable()
                ->after('membership_duration');

            $table->date('membership_expires_at')
                ->nullable()
                ->after('membership_started_at');

        });
    }

    public function down(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->dropColumn([
                'membership_duration',
                'membership_started_at',
                'membership_expires_at',
            ]);

        });
    }
};
