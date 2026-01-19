<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('naam'); // bijv. "Periode 1 - 2024/2025"
            $table->date('start_datum');
            $table->date('eind_datum');
            $table->boolean('inschrijving_open')->default(false);
            $table->date('inschrijving_start')->nullable();
            $table->date('inschrijving_eind')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};
