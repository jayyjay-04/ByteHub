<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {

            $table->id();

            /*
             * User who performed the action.
             *
             * Nullable in case the related account
             * is deleted later.
             */
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /*
             * What we show in the Audit Trail.
             *
             * Examples:
             *
             * 2023400123
             * Treasurer
             * Secretary
             * Admin
             */
            $table->string('actor');

            /*
             * Examples:
             *
             * Approved a payment
             * Rejected a payment
             * Deleted a student record
             * Approved a membership application
             */
            $table->string('action');

            $table->timestamps();

            /*
             * Helpful indexes for sorting.
             */
            $table->index('actor');
            $table->index('created_at');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
