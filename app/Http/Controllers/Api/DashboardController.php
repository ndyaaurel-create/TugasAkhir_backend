<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = now()->toDateString();

        // 💧 WATER DATA
        $water = $user->waterRecords()
            ->whereDate('date', $today)
            ->sum('amount');

        $waterTarget = 2500;

        if ($water >= 2500) {
            $waterStatus = 'Tercapai';
        } elseif ($water >= 1500) {
            $waterStatus = 'Hampir tercapai';
        } else {
            $waterStatus = 'Belum';
        }

        // 💩 POOP DATA
        $poop = $user->records()
            ->whereDate('date', $today)
            ->first();

        $poopFrequency = $poop?->frequency ?? 0;

        if ($poopFrequency == 0) {
            $poopStatus = 'Belum BAB hari ini';
        } elseif ($poopFrequency <= 2) {
            $poopStatus = 'BAB normal';
        } else {
            $poopStatus = 'BAB terlalu sering';
        }

        // 🍽️ FOOD DATA
        $foodRecords = $user->foodRecords()
            ->whereDate('date', $today)
            ->get();

        $foods = $foodRecords
            ->pluck('category')
            ->toArray();

        // 📊 FOOD STATISTICS
        // untuk pie chart
        $statistics = [
            [
                'name' => 'Karbohidrat',
                'value' => in_array('makanan_pokok', $foods) ? 1 : 0
            ],
            [
                'name' => 'Protein',
                'value' => in_array('lauk_pauk', $foods) ? 1 : 0
            ],
            [
                'name' => 'Sayuran',
                'value' => in_array('sayur', $foods) ? 1 : 0
            ],
            [
                'name' => 'Buah-buahan',
                'value' => in_array('buah', $foods) ? 1 : 0
            ],
            [
                'name' => 'Susu',
                'value' => in_array('susu', $foods) ? 1 : 0
            ]
        ];

        // 📋 DAILY NOTES
        // checklist otomatis
        $dailyNotes = [
            [
                'title' => round($water / 1000, 1) . ' Liter konsumsi air',
                'checked' => $water > 0
            ],
            [
                'title' => $poopFrequency . 'x pup',
                'checked' => $poopFrequency > 0
            ],
            [
                'title' => $foodRecords->count() . 'x makan',
                'checked' => $foodRecords->count() > 0
            ]
        ];

        // 📝 DYNAMIC NOTE
        // berubah sesuai kondisi user
        $note = [
            'title' => '💩 BAB yang Sehat',
            'content' => 'BAB normal terjadi 1–2 kali sehari dengan tekstur lunak dan mudah dikeluarkan. Kurang dari itu bisa jadi tanda sembelit.'
        ];

        // 💧 kurang minum
        if ($water < 2000) {
            $note = [
                'title' => '💧 Pentingnya Hidrasi',
                'content' => 'Minum 8 gelas air sehari membantu melancarkan pencernaan, mencegah sembelit, dan menjaga kesehatan usus.'
            ];
        }

        // 💩 belum BAB
        elseif ($poopFrequency == 0) {

            $note = [
                'title' => '💩 BAB yang Sehat',
                'content' => 'BAB normal terjadi 1–2 kali sehari dengan tekstur lunak dan mudah dikeluarkan. Kurang dari itu bisa jadi tanda sembelit.'
            ];
        }

        // 🥦 kurang sayur / buah
        elseif (
            !in_array('sayur', $foods) ||
            !in_array('buah', $foods)
        ) {

            $note = [
                'title' => '🥦 Manfaat Serat',
                'content' => 'Serat dari sayur dan buah membantu pergerakan usus, menurunkan kolesterol, dan menjaga kadar gula darah tetap stabil.'
            ];
        }

        // 🍎 kurang buah
        elseif (!in_array('buah', $foods)) {

            $note = [
                'title' => '🍎 Buah & Kesehatan Usus',
                'content' => 'Pepaya, pisang, dan apel mengandung enzim dan serat alami yang membantu pencernaan dan menjaga bakteri baik di usus.'
            ];
        }

        // 🍗 kurang protein
        elseif (!in_array('lauk_pauk', $foods)) {

            $note = [
                'title' => '🍗 Protein untuk Usus',
                'content' => 'Protein dari ikan, tahu, dan tempe lebih mudah dicerna dibanding daging merah dan lebih ramah untuk kesehatan usus.'
            ];
        }

        // 🥛 kurang susu
        elseif (!in_array('susu', $foods)) {

            $note = [
                'title' => '🥛 Probiotik & Usus',
                'content' => 'Yogurt dan susu fermentasi mengandung probiotik yang menjaga keseimbangan bakteri baik di usus dan meningkatkan imunitas.'
            ];
        }

        // 🍚 kurang karbohidrat
        elseif (!in_array('makanan_pokok', $foods)) {

            $note = [
                'title' => '🍚 Karbohidrat & Pencernaan',
                'content' => 'Pilih karbohidrat kompleks seperti nasi merah atau oat yang kaya serat dan dicerna lebih lambat, baik untuk usus.'
            ];
        }

        // 📦 RESPONSE
        return response()->json([

            // 👤 USER
            'user' => [
                'name' => $user->name
            ],

            // 💧 WATER CARD
            'water' => [
                'amount' => round($water / 1000, 1),
                'target' => 2.5,
                'status' => $waterStatus
            ],

            // 💩 POOP CARD
            'poop' => [
                'status' => $poopStatus,
                'frequency' => $poopFrequency
            ],

            // 📊 PIE CHART
            'statistics' => $statistics,

            // 📋 CHECKLIST
            'daily_notes' => $dailyNotes,

            // 📝 NOTE
            'note' => $note
        ]);
    }
}