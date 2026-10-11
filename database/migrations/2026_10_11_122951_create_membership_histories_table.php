<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_histories', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relationships
            |--------------------------------------------------------------------------
            |
            | user_id is nullable intentionally.
            |
            | If an account is permanently deleted later, the historical
            | membership record should remain available in the archive.
            |
            */

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('academic_period_id')
                ->constrained('academic_periods')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Member Snapshot
            |--------------------------------------------------------------------------
            |
            | These values are stored as a snapshot so old academic-period
            | records do not change when the current MemberProfile changes.
            |
            */

            $table->string('student_number');

            $table->string('membership_id')
                ->nullable();

            $table->string('first_name');

            $table->string('middle_name')
                ->nullable();

            $table->string('last_name');

            $table->string('course')
                ->nullable();

            $table->string('year_level')
                ->nullable();

            $table->string('section')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Role Snapshot
            |--------------------------------------------------------------------------
            */

            $table->string('role')
                ->default('member');

            $table->string('officer_position')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Membership Dates
            |--------------------------------------------------------------------------
            */

            $table->dateTime('membership_started_at')
                ->nullable();

            $table->dateTime('membership_expires_at')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Historical Status
            |--------------------------------------------------------------------------
            */

            $table->string('status')
                ->default('active');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Membership Archive
            |--------------------------------------------------------------------------
            |
            | One user should only have one membership-history record
            | for the same academic period.
            |
            */

            $table->unique([
                'user_id',
                'academic_period_id',
            ]);

            $table->index('student_number');
            $table->index('last_name');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_histories');
    }
};
