<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->text('description');

            $table->string('venue');

            $table->date('event_date');

            $table->time('event_time');

            $table->string('poster')->nullable();

            $table->integer('max_participants');

            $table->date('registration_deadline');

            $table->enum('registration_status', [

                'open',

                'closed',

            ])->default('open');

            $table->enum('event_status', [

                'upcoming',

                'present',

                'finished',

            ])->default('upcoming');

            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
