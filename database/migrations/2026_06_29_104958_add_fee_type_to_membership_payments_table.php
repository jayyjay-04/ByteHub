<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->enum('fee_type', [
                'membership',
                'event',
                'merchandise',
            ])->default('membership')->after('user_id');

        });
    }

    public function down(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->dropColumn('fee_type');

        });
    }
};
