<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('selection_benchmarks', function (Blueprint $table) {
            $table->id();
            $table->string('source_file');
            $table->string('source_hash', 64)->index();
            $table->unsignedSmallInteger('year')->default(2024)->index();
            $table->string('institution')->index();
            $table->string('formation_name')->default('PRANATA KOMPUTER AHLI PERTAMA');
            $table->text('location')->nullable();
            $table->string('formation_type', 60)->default('UMUM')->index();
            $table->string('participant_no', 40)->index();
            $table->string('participant_name');
            $table->string('education')->nullable();
            $table->decimal('gpa', 4, 2)->nullable();
            $table->unsignedSmallInteger('twk')->nullable();
            $table->unsignedSmallInteger('tiu')->nullable();
            $table->unsignedSmallInteger('tkp')->nullable();
            $table->unsignedSmallInteger('skd_total')->nullable();
            $table->decimal('skd_scale_100', 7, 3)->nullable();
            $table->decimal('skd_weighted', 7, 3)->nullable();
            $table->decimal('skb_total', 7, 3)->nullable();
            $table->decimal('skb_weighted', 7, 3)->nullable();
            $table->json('skb_breakdown_json')->nullable();
            $table->decimal('final_score', 7, 3)->nullable()->index();
            $table->string('status_code', 30)->index();
            $table->string('status_label', 120);
            $table->boolean('is_passed')->default(false)->index();
            $table->timestamps();

            $table->unique(['source_hash', 'participant_no'], 'benchmarks_source_participant_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selection_benchmarks');
    }
};
