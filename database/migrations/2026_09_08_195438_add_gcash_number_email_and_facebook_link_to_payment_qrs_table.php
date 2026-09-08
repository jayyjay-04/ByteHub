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
        Schema::table('payment_qrs', function (Blueprint $table) {
            $table->string('gcash_number')->nullable()->after('qr_code');
            $table->string('email')->nullable()->after('contact_number');
            $table->string('facebook_link')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_qrs', function (Blueprint $table) {
            $table->dropColumn([
                'gcash_number',
                'email',
                'facebook_link',
            ]);
        });
    }
};
