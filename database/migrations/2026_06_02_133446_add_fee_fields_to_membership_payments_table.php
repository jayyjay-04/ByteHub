<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->decimal('amount', 10, 2)
                ->default(150)
                ->after('user_id');

            $table->foreignId('approved_by')
                ->nullable()
                ->after('payment_status')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')
                ->nullable()
                ->after('approved_by');

            $table->text('remarks')
                ->nullable()
                ->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {

            $table->dropColumn('amount');
            $table->dropColumn('approved_at');
            $table->dropColumn('remarks');

            $table->dropConstrainedForeignId('approved_by');
        });
    }
};
