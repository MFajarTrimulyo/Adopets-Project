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
        Schema::create('adoptions', function (Blueprint $table) {
            $table->char('id_adoption', 10)->primary();
            $table->char('fk_user_id');
            $table->char('fk_animal');
            $table->dateTime('application_date');
            $table->dateTime('description');
            $table->foreignId('fk_status');
            $table->timestamps();

            $table->foreign('fk_user_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('fk_animal')->references('id_animal')->on('animals')->onDelete('cascade');
            $table->foreign('fk_status')->references('id_status')->on('statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoptions');
    }
};
