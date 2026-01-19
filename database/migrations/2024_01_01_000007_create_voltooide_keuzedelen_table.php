<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voltooide_keuzedelen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('keuzedeel_titel');
            $table->string('keuzedeel_code')->nullable();
            $table->date('afgerond_op');
            $table->string('cijfer')->nullable();
            $table->string('bron')->default('handmatig'); // 'handmatig', 'eduarte', 'powerbi'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voltooide_keuzedelen');
    }
};