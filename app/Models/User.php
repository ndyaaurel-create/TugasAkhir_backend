<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\PoopRecord;
use App\Models\WaterRecord;
use App\Models\FoodRecord;
use App\Models\Notification;
use App\Models\WeeklyAnalysis;
use App\Models\MonthlyAnalysis;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function poopRecords()
    {
        return $this->hasMany(PoopRecord::class);
    }

    public function waterRecords()
    {
        return $this->hasMany(WaterRecord::class);
    }

    public function foodRecords()
    {
        return $this->hasMany(FoodRecord::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function weeklyAnalyses()
    {
        return $this->hasMany(WeeklyAnalysis::class);
    }

    public function monthlyAnalyses()
    {
        return $this->hasMany(MonthlyAnalysis::class);
    }
}
