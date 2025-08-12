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
        Schema::create('checks', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id');
            $table->integer('supervisor_id');
            $table->double('result')->nullable();
            $table->integer('cp');
            $table->integer('trestbps');
            $table->integer('chol');
            $table->integer('fbs');
            $table->integer('restecg');
            $table->integer('thalach');
            $table->integer('exang');
            $table->double('oldpeak');
            $table->integer('slope');
            $table->integer('ca');
            $table->integer('thal');
            $table->integer('target');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checks');
    }
};
