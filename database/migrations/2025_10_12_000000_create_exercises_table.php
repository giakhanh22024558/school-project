<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * EXERCISES TABLE
         * e.g., “Math Quiz”, “English Test”
         */
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('difficulty')->nullable();
            $table->timestamps();
        });

        /**
         * QUESTIONS TABLE
         * Belongs to an exercise
         */
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_id')->constrained()->onDelete('cascade');
            $table->text();
            $table->text('question_text');
            $table->float('score')->default(1);
            $table->integer('order_index')->default(0);
            $table->json('metadata')->nullable(); // for flexible fields like blanks, hints, etc.
            $table->timestamps();
        });

        /**
         * QUESTION_CHOICES TABLE
         * Used for multiple choice / matching / true-false
         */
        Schema::create('question_choices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->text('choice_text');
            $table->boolean('is_correct')->default(false);
            $table->string('match_key')->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        /**
         * QUESTION_ANSWERS TABLE
         * Stores user responses
         */
        Schema::create('question_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('selected_choice_id')->nullable()->constrained('question_choices')->onDelete('set null');
            $table->text('answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_answers');
        Schema::dropIfExists('question_choices');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('exercises');
    }
};
