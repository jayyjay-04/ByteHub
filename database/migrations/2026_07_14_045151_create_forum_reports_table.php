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
        Schema::create('forum_reports', function (Blueprint $table) {

            $table->id();

            // Who reported it

            $table->foreignId('reporter_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Reported post

            $table->foreignId('forum_post_id')
                ->nullable()
                ->constrained('forum_posts')
                ->cascadeOnDelete();

            // Reported comment

            $table->foreignId('forum_comment_id')
                ->nullable()
                ->constrained('forum_comments')
                ->cascadeOnDelete();

            // Report reason

            $table->enum('reason', [

                'spam',

                'harassment',

                'prohibited_content',

                'other',

            ]);

            $table->text('description')
                ->nullable();

            // Moderation status

            $table->enum('status', [

                'pending',

                'hidden',

                'deleted',

                'resolved',

            ])
                ->default('pending');

            // Moderator

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')
                ->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_reports');
    }
};
