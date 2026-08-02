<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('fees', 'duration_months')) {

            Schema::table('fees', function (Blueprint $table) {

                $table->unsignedTinyInteger('duration_months')
                    ->nullable()
                    ->after('amount');

            });

        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fees', 'duration_months')) {

            Schema::table('fees', function (Blueprint $table) {

                $table->dropColumn('duration_months');

            });

        }
    }
};
