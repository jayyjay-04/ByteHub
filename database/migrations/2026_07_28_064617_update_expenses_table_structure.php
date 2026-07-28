<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('expenses', 'expense_name')) {

            Schema::table('expenses', function (Blueprint $table) {

                $table->renameColumn('expense_name', 'title');

            });

        }

        if (Schema::hasColumn('expenses', 'remarks')) {

            Schema::table('expenses', function (Blueprint $table) {

                $table->renameColumn('remarks', 'description');

            });

        }

        Schema::table('expenses', function (Blueprint $table) {

            if (! Schema::hasColumn('expenses', 'category')) {

                $table->string('category')->after('title');

            }

            if (! Schema::hasColumn('expenses', 'status')) {

                $table->enum('status', [
                    'pending',
                    'approved',
                    'rejected',
                ])->default('pending');

            }

            if (! Schema::hasColumn('expenses', 'attachment')) {

                $table->string('attachment')->nullable();

            }

        });
    }

    public function down(): void
    {
        //
    }
};
