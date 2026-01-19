<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inschrijvingen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('keuzedeel_id')->constrained('keuzedelen')->onDelete('cascade');
            $table->timestamp('ingeschreven_op');
            $table->enum('status', ['ingeschreven', 'geannuleerd', 'afgerond'])->default('ingeschreven');
            $table->timestamps();
            
            // Voorkom dubbele inschrijvingen
            $table->unique(['user_id', 'keuzedeel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inschrijvingen');
    }
};
