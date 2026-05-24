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
        Schema::create('monthly_analyses', function (Blueprint $table) {

            $table->id();

            // relasi user
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // periode bulan
            $table->date('start_date');
            $table->date('end_date');

            // skor utama
            $table->integer('digestive_score')->default(0);

            // rata-rata bulanan
            $table->integer('water_score')->default(0);
            $table->integer('nutrition_score')->default(0);
            $table->integer('poop_score')->default(0);

            // status utama
            $table->string('status')->default('Buruk');

            // hari aktif pencatatan
            $table->integer('active_days')->default(0);

            // kategori makanan
            $table->integer('main_food_days')->default(0);
            $table->integer('side_dish_days')->default(0);
            $table->integer('vegetable_days')->default(0);
            $table->integer('fruit_days')->default(0);
            $table->integer('milk_days')->default(0);

            // tekstur BAB
            $table->integer('normal_count')->default(0);
            $table->integer('hard_count')->default(0);
            $table->integer('soft_count')->default(0);

            // tren mingguan
            $table->json('weekly_trends')->nullable();

            // hasil diagnosis
            $table->json('diagnosis_details')->nullable();

            // saran virtual
            $table->json('doctor_suggestions')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_analyses');
    }
};
