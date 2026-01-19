<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuzedeel_opleiding', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keuzedeel_id')->constrained('keuzedelen')->onDelete('cascade');
            $table->foreignId('opleiding_id')->constrained('opleidingen')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuzedeel_opleiding');
    }
};
