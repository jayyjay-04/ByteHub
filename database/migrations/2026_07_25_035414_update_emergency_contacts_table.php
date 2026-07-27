<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emergency_contacts', function (Blueprint $table) {

            if (Schema::hasColumn('emergency_contacts', 'address')) {
                $table->dropColumn('address');
            }

            if (! Schema::hasColumn('emergency_contacts', 'province')) {
                $table->string('province')->after('contact_number');
            }

            if (! Schema::hasColumn('emergency_contacts', 'city')) {
                $table->string('city')->after('province');
            }

            if (! Schema::hasColumn('emergency_contacts', 'barangay')) {
                $table->string('barangay')->after('city');
            }

            if (! Schema::hasColumn('emergency_contacts', 'street_address')) {
                $table->string('street_address')->after('barangay');
            }

        });
    }

    public function down(): void
    {
        Schema::table('emergency_contacts', function (Blueprint $table) {
            $table->dropColumn([
                'province',
                'city',
                'barangay',
                'street_address',
            ]);

            $table->text('address');
        });
    }
};
