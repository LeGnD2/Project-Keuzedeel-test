<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuzedelen', function (Blueprint $table) {
            $table->id();
            $table->string('titel');
            $table->text('beschrijving');
            $table->foreignId('periode_id')->constrained('periodes')->onDelete('cascade');
            $table->string('docent')->nullable();
            $table->string('locatie')->nullable();
            $table->integer('min_studenten')->default(15);
            $table->integer('max_studenten')->default(30);
            $table->boolean('is_actief')->default(true);
            $table->boolean('is_herhaalbaar')->default(false);
            $table->integer('instantie_nummer')->default(1);
            $table->string('afbeelding')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuzedelen');
    }
};
