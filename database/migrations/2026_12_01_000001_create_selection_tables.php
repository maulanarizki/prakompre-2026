<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('formation_title')->default('Pranata Komputer Ahli Pertama');
            $table->string('agency')->default('Badan Pusat Statistik (BPS) — Kantor Regional Jawa Timur');
            $table->string('education_major')->default('S-1 / D-IV Rumpun Ilmu Komputer & Informatika');
            $table->unsignedSmallInteger('skd_2024_twk')->nullable();
            $table->unsignedSmallInteger('skd_2024_tiu')->nullable();
            $table->unsignedSmallInteger('skd_2024_tkp')->nullable();
            $table->string('skd_2024_participant_no')->nullable();
            $table->boolean('use_skd_2024')->default(true);
            $table->boolean('nik_verified')->default(false);
            $table->boolean('education_level_verified')->default(false);
            $table->string('skd_certificate_path')->nullable();
            $table->string('sscasn_status', 40)->default('drafting');
            $table->decimal('target_skb_cat', 5, 2)->default(85.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code', 60);
            $table->string('title');
            $table->string('category', 40);
            $table->text('description')->nullable();
            $table->string('external_url')->nullable();
            $table->boolean('is_required')->default(true);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->text('user_notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'code']);
        });

        Schema::create('exam_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('phase_code', 60);
            $table->string('title');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 30)->default('pending');
            $table->boolean('is_critical')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'phase_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_milestones');
        Schema::dropIfExists('admin_checklists');
        Schema::dropIfExists('study_profiles');
    }
};
