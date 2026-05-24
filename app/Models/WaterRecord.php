<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'amount', // jumlah cup
        'liter'   // hasil konversi
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
