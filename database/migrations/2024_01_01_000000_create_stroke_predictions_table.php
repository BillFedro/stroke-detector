<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stroke_predictions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('age');
            $table->enum('gender', ['Male', 'Female']);
            $table->boolean('hypertension')->default(false);
            $table->boolean('heart_disease')->default(false);
            $table->enum('ever_married', ['Yes', 'No']);
            $table->enum('work_type', ['Private', 'Self-employed', 'Govt_job', 'children', 'Never_worked']);
            $table->enum('residence_type', ['Urban', 'Rural']);
            $table->decimal('avg_glucose_level', 8, 2);
            $table->decimal('bmi', 5, 2);
            $table->enum('smoking_status', ['formerly smoked', 'never smoked', 'smokes', 'Unknown']);
            $table->decimal('stroke_risk_percentage', 5, 2);
            $table->enum('risk_level', ['Low', 'Medium', 'High']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stroke_predictions');
    }
};
