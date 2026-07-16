<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('member_profiles', function ($table) {
            $table->dropColumn('position');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function ($table) {
            $table->string('position')->nullable();
        });
    }
};
