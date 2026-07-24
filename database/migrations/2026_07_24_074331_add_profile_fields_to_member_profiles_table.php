<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {

            $table->string('address')->nullable()->after('mobile_number');

            $table->date('date_of_birth')->nullable()->after('address');

            $table->enum('gender', [
                'Male',
                'Female',
            ])->nullable()->after('date_of_birth');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            //
        });
    }
};
