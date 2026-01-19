<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('microsoft_id')->unique()->nullable()->after('id');
            $table->unsignedBigInteger('opleiding_id')->nullable()->after('email');
            $table->enum('role', ['student', 'admin', 'slber'])->default('student')->after('opleiding_id');
            
            $table->foreign('opleiding_id')->references('id')->on('opleidingen')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['opleiding_id']);
            $table->dropColumn(['microsoft_id', 'opleiding_id', 'role']);
        });
    }
};