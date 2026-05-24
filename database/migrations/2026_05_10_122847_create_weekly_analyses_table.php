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
        Schema::create('weekly_analyses', function (Blueprint $table) {
             $table->id();

            // relasi user
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // periode analisis
            $table->date('start_date');
            $table->date('end_date');

            // skor utama
            $table->integer('digestive_score')->default(0);

            // detail skor
            $table->integer('water_score')->default(0);
            $table->integer('nutrition_score')->default(0);
            $table->integer('poop_score')->default(0);

            // status + insight
            $table->string('status')->default('Buruk');
            $table->text('diagnosis')->nullable();

            // tekstur BAB
            $table->integer('hard_count')->default(0);
            $table->integer('normal_count')->default(0);
            $table->integer('soft_count')->default(0);

            // kategori makanan
            $table->integer('main_food_count')->default(0);
            $table->integer('side_dish_count')->default(0);
            $table->integer('vegetable_count')->default(0);
            $table->integer('fruit_count')->default(0);
            $table->integer('milk_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_analyses');
    }
};
