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
            | Optional Event Fee
            |--------------------------------------------------------------------------
            */

            $table->decimal(

                'event_fee',

                10,

                2

            )->nullable()->after(

                'registration_required'

            );

        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->dropColumn(

                'event_fee'

            );

        });
    }
};
