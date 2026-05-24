<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',

        'start_date',
        'end_date',

        'digestive_score',

        'water_score',
        'nutrition_score',
        'poop_score',

        'status',

        'active_days',

        // kategori makanan
        'main_food_days',
        'side_dish_days',
        'vegetable_days',
        'fruit_days',
        'milk_days',

        // tekstur BAB
        'normal_count',
        'hard_count',
        'soft_count',

        // tren mingguan
        'weekly_trends',

        // hasil diagnosis
        'diagnosis_details',

        // saran virtual
        'doctor_suggestions',
    ];

    protected $casts = [

        'start_date' => 'date',
        'end_date' => 'date',

        'weekly_trends' => 'array',

        'diagnosis_details' => 'array',

        'doctor_suggestions' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
