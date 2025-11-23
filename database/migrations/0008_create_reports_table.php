<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->char('id_report', 20)->primary();
            $table->string('photo');
            $table->char('fk_user_id');
            $table->foreignId('fk_animal_type');
            $table->decimal('location', 11, 8);
            $table->datetime('reported_at');
            $table->foreignId('fk_status');
            $table->text('information');
            $table->timestamps();

            $table->foreign('fk_user_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('fk_animal_type')->references('id_animal_type')->on('animal_types')->onDelete('cascade');
            $table->foreign('fk_status')->references('id_status')->on('statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
