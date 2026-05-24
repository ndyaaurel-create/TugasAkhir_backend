<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyAnalysis extends Model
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
        'diagnosis',

        'hard_count',
        'normal_count',
        'soft_count',

        'main_food_count',
        'side_dish_count',
        'vegetable_count',
        'fruit_count',
        'milk_count',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
