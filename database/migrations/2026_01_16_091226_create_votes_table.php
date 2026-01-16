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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_choice');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_poll');
            $table->unsignedBigInteger('id_division');
            $table->timestamps();

            $table->foreign('id_choice')->references('id')->on('choices')->onDelete('cascade');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_poll')->references('id')->on('polls')->onDelete('cascade');
            $table->foreign('id_division')->references('id')->on('divisions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
