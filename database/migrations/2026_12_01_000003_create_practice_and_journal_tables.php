<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subtopic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('q_type', 20)->default('mcq'); // mcq, flashcard
            $table->text('stem');
            $table->json('options')->nullable();
            $table->text('correct_answer')->nullable();
            $table->longText('explanation_md')->nullable();
            $table->string('source_ref')->nullable();
            $table->string('difficulty', 20)->default('sedang');
            $table->unsignedTinyInteger('flashcard_confidence')->default(0); // 0=new, 1=ulangi, 2=hafal
            $table->timestamp('last_reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('question_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('mode', 30)->default('practice'); // practice, cat_simulation
            $table->unsignedInteger('total_questions');
            $table->unsignedInteger('correct_count');
            $table->decimal('score', 5, 2);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->json('answers_json')->nullable();
            $table->json('breakdown_json')->nullable();
            $table->timestamps();
        });

        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subtopic_id')->nullable()->constrained()->nullOnDelete();
            $table->date('studied_on');
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->unsignedTinyInteger('confidence_after')->nullable();
            $table->text('reflection_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
        Schema::dropIfExists('question_attempts');
        Schema::dropIfExists('questions');
    }
};
