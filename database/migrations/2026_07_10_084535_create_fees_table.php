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
        Schema::create('fees', function (Blueprint $table) {

            $table->id();

            // Basic Information
            $table->string('title');
            $table->text('description');

            // Fee Details
            $table->enum('fee_type', [
                'membership',
                'event',
                'merchandise',
            ]);

            $table->decimal('amount', 10, 2);

            $table->date('due_date');

            $table->enum('status', [
                'open',
                'closed',
            ])->default('open');

            // Admin who created the fee
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};
