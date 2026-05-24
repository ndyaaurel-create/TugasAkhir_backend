<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodRecord extends Model
{
    use HasFactory;
     
    protected $fillable = [
        'user_id',
        'foods', //['makanan_pokok', 'lauk_pauk', 'susu', 'buah', 'sayur']
        'date',
        'time'
    ];

    protected $casts = [
        'foods' => 'array',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}