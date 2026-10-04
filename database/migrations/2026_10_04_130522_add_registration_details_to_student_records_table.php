<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_records', function (Blueprint $table) {

            $table->string('mobile_number', 11)
                ->nullable()
                ->after('last_name');

            $table->string('guardian_name')
                ->nullable()
                ->after('section');

            $table->string('relationship')
                ->nullable()
                ->after('guardian_name');

            $table->string('guardian_contact_number', 11)
                ->nullable()
                ->after('relationship');

            $table->string('province')
                ->nullable()
                ->after('guardian_contact_number');

            $table->string('city')
                ->nullable()
                ->after('province');

            $table->string('barangay')
                ->nullable()
                ->after('city');

            $table->string('street_address')
                ->nullable()
                ->after('barangay');

        });
    }

    public function down(): void
    {
        Schema::table('student_records', function (Blueprint $table) {

            $table->dropColumn([
                'mobile_number',
                'guardian_name',
                'relationship',
                'guardian_contact_number',
                'province',
                'city',
                'barangay',
                'street_address',
            ]);

        });
    }
};
