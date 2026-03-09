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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->integer('m_round');
            $table->foreignId('t_id')->constrained('tournaments')->onDelete('cascade');
            $table->foreignId('p_id1')->constrained('players')->onDelete('cascade');
            $table->foreignId('p_id2')->nullable()->constrained('players')->onDelete('cascade');
            $table->foreignId('s_id')->nullable()->constrained('scores')->onDelete('cascade');
            $table->integer('p_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
