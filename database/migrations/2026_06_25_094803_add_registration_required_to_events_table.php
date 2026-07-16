<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Event Registration Requirement
            |--------------------------------------------------------------------------
            */

            $table->boolean('registration_required')
                ->default(true)
                ->after('registration_deadline');

        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->dropColumn(
                'registration_required'
            );

        });
    }
};
