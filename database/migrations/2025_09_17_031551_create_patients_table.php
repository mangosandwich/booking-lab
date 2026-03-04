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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('gender', ['L', 'P']); // L = Laki-laki, P = Perempuan
            $table->date('birth_date')->nullable();
            $table->string('age')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('job')->nullable();
            $table->string('religion')->nullable();
            $table->string('last_education')->nullable();
            $table->string('no_rm')->unique();
            $table->string('pembiayaan')->nullable();
            $table->string('pembiayaan_lainnya')->nullable();
            $table->string('no_bpjs')->nullable();
            $table->date('date_first_visit')->nullable();
            $table->date('date_last_visit')->nullable();
            $table->string('joined_prolanis')->nullable(); // misal: 'prb'
            $table->string('parent_name')->nullable();
            $table->string('parent_birthdate')->nullable();
            $table->string('parent_age')->nullable();
            $table->string('parrent_address')->nullable();
            $table->string('parrent_phone_number')->nullable();
            $table->string('parrent_job')->nullable();
            $table->string('parrent_religion')->nullable();
            $table->string('parrent_last_education')->nullable();
            $table->string('heteroanamnesis_name')->nullable();
            $table->string('heteroanamnesis_birthdate')->nullable();
            $table->string('heteroanamnesis_age')->nullable();
            $table->string('heteroanamnesis_gender')->nullable();
            $table->string('heteroanamnesis_address')->nullable();
            $table->string('heteroanamnesis_phone_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
