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
        Schema::create('patient_sub_data', function (Blueprint $table) {
            $table->id();
            $table->string('form_id');
            $table->string('form_module');
            $table->foreignId('patient_id')->constrained('patients');
            $table->jsonb('document');
            $table->timestamps();

            $table->foreign('form_module')
                ->references('module')->on('dynamic_forms')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_sub_data');
    }
};
