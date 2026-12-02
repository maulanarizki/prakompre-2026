<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_profiles', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('education_major');
            $table->string('skd_2024_cert_no', 100)->nullable()->after('skd_2024_participant_no');
            $table->date('skd_2024_exam_date')->nullable()->after('skd_2024_cert_no');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->string('session_pack', 30)->nullable()->index()->after('q_type');
        });

        Schema::table('question_attempts', function (Blueprint $table) {
            $table->string('session_pack', 30)->nullable()->index()->after('mode');
            $table->json('weak_topics_json')->nullable()->after('breakdown_json');
            $table->json('wrong_question_ids_json')->nullable()->after('weak_topics_json');
        });
    }

    public function down(): void
    {
        Schema::table('question_attempts', function (Blueprint $table) {
            $table->dropColumn(['session_pack', 'weak_topics_json', 'wrong_question_ids_json']);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('session_pack');
        });

        Schema::table('study_profiles', function (Blueprint $table) {
            $table->dropColumn(['avatar_path', 'skd_2024_cert_no', 'skd_2024_exam_date']);
        });
    }
};
