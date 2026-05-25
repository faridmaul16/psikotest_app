<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000001_create_psikotest_tables.php
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. USERS ─────────────────────────────────────────
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['super_admin', 'hr_admin', 'hr_staff', 'candidate'])->default('candidate');
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // ── 2. TEST CATEGORIES ───────────────────────────────
        Schema::create('test_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color')->default('#3B82F6');
            $table->enum('scoring_type', [
                'correct_answer',
                'likert',
                'weighted',
                'opinion'
            ])->default('correct_answer');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // ── 3. QUESTIONS (Bank Soal) ─────────────────────────
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('test_categories')->onDelete('cascade');
            $table->text('question_text');
            $table->string('question_image')->nullable();
            $table->enum('question_type', [
                'multiple_choice',
                'true_false',
                'essay',
                'likert',
                'matrix',
                'disc_matrix ',
                'opinion'          // ← pilihan ganda tanpa kunci jawaban benar/salah
            ])->default('multiple_choice');
            $table->integer('time_limit')->nullable();
            $table->integer('point')->default(1);
            $table->integer('difficulty')->default(2);
            $table->text('explanation')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        // ── 4. QUESTION OPTIONS (Pilihan Jawaban) ────────────
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->string('option_label');
            $table->text('option_text');
            $table->string('option_image')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->decimal('score_value', 5, 2)->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // ── 5. TEST PACKAGES (Paket Tes) ────────────────────
        Schema::create('test_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->integer('total_duration')->default(60);
            $table->boolean('randomize_questions')->default(true);
            $table->boolean('show_result_to_candidate')->default(false);
            $table->boolean('allow_review')->default(false);
            $table->integer('passing_score')->default(60);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        // ── 6. TEST PACKAGE SECTIONS ─────────────────────────
        Schema::create('test_package_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('test_packages')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('test_categories');
            $table->integer('question_count')->default(10);
            $table->integer('duration')->default(15);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // ── 7. TEST SESSIONS ─────────────────────────────────
        Schema::create('test_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('test_packages');
            $table->string('session_name');
            $table->string('session_code')->unique();
            $table->text('description')->nullable();
            $table->string('position_applied');
            $table->string('department');
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->integer('max_candidates')->nullable();
            $table->enum('status', [
                'draft', 'published', 'ongoing', 'completed', 'cancelled'
            ])->default('draft');
            $table->string('proctor_name')->nullable();
            $table->text('instructions')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        // ── 8. SESSION CANDIDATES ─────────────────────────────
        Schema::create('session_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('test_sessions')->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('users');
            $table->string('invitation_token')->unique();
            $table->enum('status', [
                'invited', 'confirmed', 'in_progress',
                'completed', 'absent', 'disqualified'
            ])->default('invited');
            $table->timestamp('invitation_sent_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->integer('tab_switch_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // ── 9. CANDIDATE ANSWERS ──────────────────────────────
        Schema::create('candidate_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_candidate_id')->constrained('session_candidates')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('questions');
            $table->foreignId('selected_option_id')->nullable()->constrained('question_options');
            $table->text('essay_answer')->nullable();
            $table->integer('likert_value')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->decimal('score_earned', 8, 2)->default(0);
            $table->integer('time_spent')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['session_candidate_id', 'question_id']);
        });

        // ── 10. TEST RESULTS ──────────────────────────────────
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_candidate_id')->constrained('session_candidates')->onDelete('cascade')->unique();
            $table->decimal('total_score', 8, 2)->default(0);
            $table->decimal('max_score', 8, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->boolean('is_passed')->default(false);
            $table->enum('recommendation', [
                'highly_recommended', 'recommended', 'consider', 'not_recommended'
            ])->nullable();
            $table->json('category_scores')->nullable();
            $table->json('personality_profile')->nullable();
            $table->text('hr_notes')->nullable();
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->boolean('is_published')->default(false);
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // ── 11. INVITATION LOGS ───────────────────────────────
        Schema::create('invitation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_candidate_id')->constrained('session_candidates');
            $table->string('email_to');
            $table->enum('type', ['initial', 'reminder', 'result'])->default('initial');
            $table->enum('status', ['sent', 'failed', 'opened'])->default('sent');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        // ── 12. ACTIVITY LOGS ────────────────────────────────
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('invitation_logs');
        Schema::dropIfExists('test_results');
        Schema::dropIfExists('candidate_answers');
        Schema::dropIfExists('session_candidates');
        Schema::dropIfExists('test_sessions');
        Schema::dropIfExists('test_package_sections');
        Schema::dropIfExists('test_packages');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('test_categories');
        Schema::dropIfExists('users');
    }
};