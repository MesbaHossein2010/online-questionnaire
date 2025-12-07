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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('forms')->cascadeOnDelete();
            $table->enum('type', [
                'radio', 'checkbox', 'text', 'textarea', 'number',
                'star', 'select', 'date', 'time', 'email', 'priority_rearrange'
            ]);
            $table->text('text');
            $table->json('options')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_required')->default(false);
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('questions');
    }

};
