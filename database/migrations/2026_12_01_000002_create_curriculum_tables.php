<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('slug')->unique();
            $table->string('category', 30); // inti, prakom_2027
            $table->string('title');
            $table->string('short_label', 80);
            $table->longText('summary_md')->nullable();
            $table->unsignedInteger('priority_weight')->default(10);
            $table->string('focus_phase', 30)->default('skb_cat'); // skb_cat, prakom_2027
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('subtopics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('title');
            $table->longText('summary_md')->nullable();
            $table->longText('detail_md')->nullable();
            $table->json('key_points')->nullable();
            $table->string('mastery_status', 30)->default('not_started'); // not_started, in_progress, understood, exam_ready
            $table->unsignedTinyInteger('confidence_score')->default(1);
            $table->date('target_date')->nullable();
            $table->timestamp('last_studied_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['topic_id', 'slug']);
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subtopic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type', 20); // pdf, link, office, image
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->string('external_url', 1000)->nullable();
            $table->string('file_ext', 20)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->unsignedInteger('last_page')->default(1);
            $table->unsignedInteger('total_pages')->nullable();
            $table->string('priority_tier', 30)->default('skb_core'); // skb_core, prakom_2027
            $table->boolean('is_read')->default(false);
            $table->string('source_hash', 64)->nullable()->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('study_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subtopic_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('resource_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->longText('content_md');
            $table->unsignedInteger('page_ref')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_notes');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('subtopics');
        Schema::dropIfExists('topics');
    }
};
