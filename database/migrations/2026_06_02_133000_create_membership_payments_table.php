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
        Schema::create('membership_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('fee_type', [
                'membership',
                'event',
                'merchandise',
            ])->default('membership');

            $table->string('payment_title')->nullable();

            $table->enum('payment_method', [
                'online',
                'cash',
            ])->default('online');

            $table->string('reference_number')->nullable();

            $table->decimal('amount', 10, 2)
                ->default(150);

            $table->string('proof_of_payment')
                ->nullable();

            $table->enum('payment_status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')
                ->nullable();

            $table->text('remarks')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_payments');
    }
};
