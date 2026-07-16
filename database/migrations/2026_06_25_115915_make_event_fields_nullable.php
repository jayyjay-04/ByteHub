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
            | Allow Null For Open Attendance Events
            |--------------------------------------------------------------------------
            */

            $table->integer('max_participants')
                ->nullable()
                ->change();

            $table->date('registration_deadline')
                ->nullable()
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Revert Changes
            |--------------------------------------------------------------------------
            */

            $table->integer('max_participants')
                ->nullable(false)
                ->change();

            $table->date('registration_deadline')
                ->nullable(false)
                ->change();

        });
    }
};
