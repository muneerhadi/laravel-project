<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Update forms table
        Schema::table('forms', function (Blueprint $table) {
            $table->dropColumn(['title_dr', 'title_ps', 'description_dr', 'description_ps']);
            $table->renameColumn('title_en', 'title');
            $table->renameColumn('description_en', 'description');
        });

        // Update questions table
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['question_text_dr', 'question_text_ps', 'options_dr', 'options_ps']);
            $table->renameColumn('question_text_en', 'question_text');
            $table->renameColumn('options_en', 'options');
        });
    }

    public function down()
    {
        // Revert forms table
        Schema::table('forms', function (Blueprint $table) {
            $table->string('title_dr');
            $table->string('title_ps');
            $table->text('description_dr')->nullable();
            $table->text('description_ps')->nullable();
            $table->renameColumn('title', 'title_en');
            $table->renameColumn('description', 'description_en');
        });

        // Revert questions table
        Schema::table('questions', function (Blueprint $table) {
            $table->text('question_text_dr');
            $table->text('question_text_ps');
            $table->json('options_dr')->nullable();
            $table->json('options_ps')->nullable();
            $table->renameColumn('question_text', 'question_text_en');
            $table->renameColumn('options', 'options_en');
        });
    }
};