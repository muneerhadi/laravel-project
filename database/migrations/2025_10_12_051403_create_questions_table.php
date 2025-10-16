<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained()->onDelete('cascade');
            $table->text('question_text_en');
            $table->text('question_text_dr');
            $table->text('question_text_ps');
            $table->enum('type', ['text', 'radio', 'checkbox', 'select', 'textarea']);
            $table->json('options_en')->nullable();
            $table->json('options_dr')->nullable();
            $table->json('options_ps')->nullable();
            $table->boolean('is_required')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
};