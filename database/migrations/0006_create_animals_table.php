<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->char('id_animal', 20)->primary();
            $table->string('foto')->nullable();
            $table->string('name');
            $table->foreignId('fk_animal_type');
            $table->string('race');
            $table->string('age');
            $table->enum('gender', ['jantan', 'betina']);
            $table->string('description')->nullable();
            $table->foreignId('fk_status');
            $table->timestamps();

            $table->foreign('fk_animal_type')->references('id_animal_type')->on('animal_types')->onDelete('cascade');
            $table->foreign('fk_status')->references('id_status')->on('statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
