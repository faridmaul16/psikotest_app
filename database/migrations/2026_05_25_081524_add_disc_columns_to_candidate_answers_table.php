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
        Schema::table('candidate_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('disc_p_option_id')->nullable()->after('selected_option_id');
            $table->unsignedBigInteger('disc_k_option_id')->nullable()->after('disc_p_option_id');

            $table->foreign('disc_p_option_id')
                ->references('id')->on('question_options')
                ->nullOnDelete();
            $table->foreign('disc_k_option_id')
                ->references('id')->on('question_options')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('candidate_answers', function (Blueprint $table) {
            $table->dropForeign(['disc_p_option_id']);
            $table->dropForeign(['disc_k_option_id']);
            $table->dropColumn(['disc_p_option_id', 'disc_k_option_id']);
        });
    }
};
