<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            $table->unique([

                'event_id',

                'user_id',

            ]);

            $table->index('event_id');

            $table->index('user_id');

        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            $table->dropUnique([

                'event_id',

                'user_id',

            ]);

            $table->dropIndex([

                'event_id',

            ]);

            $table->dropIndex([

                'user_id',

            ]);

        });
    }
};
