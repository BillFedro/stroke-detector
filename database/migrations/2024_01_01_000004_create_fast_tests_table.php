<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fast_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('face_test', ['normal', 'abnormal']);
            $table->enum('arms_test', ['normal', 'abnormal']);
            $table->enum('speech_test', ['normal', 'abnormal']);
            $table->enum('risk_level', ['low', 'medium', 'high']);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fast_tests');
    }
};
