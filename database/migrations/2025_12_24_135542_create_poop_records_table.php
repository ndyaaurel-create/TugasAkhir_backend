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
        Schema::create('poop_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // setiap record milik user
            $table->date('date'); // tanggal BAB
            $table->string('texture')->nullable(); // tekstur
            $table->integer('pain_level')->nullable(); // tingkat nyeri
            $table->boolean('blood')->default(false); // ada darah/tidak
            $table->integer('frequency')->nullable(); // frekuensi BAB
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poop_records');
    }
};
