<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\MonthlyAnalysis;
use App\Models\WaterRecord;
use App\Models\FoodRecord;
use App\Models\PoopRecord;

class MonthlyAnalysisController extends Controller
{

    // GET semua diagnosis bulanan
    public function index()
    {
        $analyses = MonthlyAnalysis::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        return response()->json([
            'message' => 'Data diagnosis bulanan berhasil diambil',
            'data' => $analyses
        ]);
    }

    // POST generate diagnosis bulanan
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $userId = Auth::id();

       // WATER RECORD
        $waterRecords = WaterRecord::where(
            'user_id',
            $userId
        )->whereBetween('date', [
            $request->start_date,
            $request->end_date
        ])->get();

        $totalWater = $waterRecords->sum('amount');

        $waterScore = min(
            100,
            ($totalWater / 56000) * 100
        );

        // FOOD RECORD
        $foodRecords = FoodRecord::where(
            'user_id',
            $userId
        )->whereBetween('date', [
            $request->start_date,
            $request->end_date
        ])->get();

        $mainFoodDays = $foodRecords
            ->where('category', 'makanan_pokok')
            ->count();

        $sideDishDays = $foodRecords
            ->where('category', 'lauk_pauk')
            ->count();

        $vegetableDays = $foodRecords
            ->where('category', 'sayur')
            ->count();

        $fruitDays = $foodRecords
            ->where('category', 'buah')
            ->count();

        $milkDays = $foodRecords
            ->where('category', 'susu')
            ->count();

        $nutritionScore = min(
            100,
            (
                $vegetableDays +
                $fruitDays +
                $milkDays
            ) * 5
        );

        //POOP RECORD
        $poopRecords = PoopRecord::where(
            'user_id',
            $userId
        )->whereBetween('date', [
            $request->start_date,
            $request->end_date
        ])->get();

        $normalCount = $poopRecords
            ->where('texture', 'Normal')
            ->count();

        $hardCount = $poopRecords
            ->where('texture', 'Keras')
            ->count();

        $softCount = $poopRecords
            ->where('texture', 'Lembek')
            ->count();

        $poopScore = min(
            100,
            $normalCount * 10
        );

        // ACTIVE DAYS
        $activeDays = $waterRecords
            ->pluck('date')
            ->unique()
            ->count();

       //FINAL SCORE
        $digestiveScore = round(
            ($waterScore + $nutritionScore + $poopScore) / 3
        );

        //STATUS
        if ($digestiveScore >= 80) {

            $status = 'Baik';

        } elseif ($digestiveScore >= 50) {

            $status = 'Cukup';

        } else {

            $status = 'Buruk';
        }

        // WEEKLY TRENDS
        $weeklyTrends = [];

        $start = Carbon::parse($request->start_date);

        for ($i = 0; $i < 4; $i++) {

            $weekStart = $start->copy()->addWeeks($i);

            $weekEnd = $weekStart->copy()->addDays(6);

            $weekWater = WaterRecord::where(
                'user_id',
                $userId
            )->whereBetween('date', [
                $weekStart,
                $weekEnd
            ])->sum('amount');

            $weekFood = FoodRecord::where(
                'user_id',
                $userId
            )->whereBetween('date', [
                $weekStart,
                $weekEnd
            ])->count();

            $weekPoop = PoopRecord::where(
                'user_id',
                $userId
            )->whereBetween('date', [
                $weekStart,
                $weekEnd
            ])->count();

            $weekScore = round(
                (
                    min(100, ($weekWater / 14000) * 100)
                    +
                    min(100, $weekFood * 5)
                    +
                    min(100, $weekPoop * 10)
                ) / 3
            );

            $weeklyTrends[] = [

                'week' => 'Mg ' . ($i + 1),

                'water' => round($weekWater / 1000, 1),

                'nutrition' => round($weekFood / 7, 1),

                'poop' => round($weekPoop / 7, 1),

                'score' => $weekScore
            ];
        }

       // DIAGNOSIS DETAILS
        $diagnosisDetails = [

            [
                'icon' => '💧',
                'title' => 'Dehidrasi Ringan',
                'description' =>
                    'Rata-rata air masih kurang dari target.',
                'badge' => 'Perlu Perhatian'
            ],

            [
                'icon' => '🥗',
                'title' => 'Nutrisi Kurang',
                'description' =>
                    'Pola makan masih belum seimbang.',
                'badge' => 'Perlu Perhatian'
            ],

            [
                'icon' => '💩',
                'title' => 'BAB Jarang',
                'description' =>
                    'Frekuensi BAB masih rendah.',
                'badge' => 'Perlu Perhatian'
            ],

            [
                'icon' => '✅',
                'title' => 'Tekstur BAB Normal',
                'description' =>
                    'Mayoritas BAB memiliki tekstur normal.',
                'badge' => 'Baik'
            ],

            [
                'icon' => '🗓️',
                'title' => 'Pencatatan Kurang Konsisten',
                'description' =>
                    'Catat kesehatan setiap hari agar hasil lebih akurat.',
                'badge' => 'Info'
            ],
        ];

        // SARAN DOKTER VIRTUAL
        $doctorSuggestions = [

            'Minum minimal 8 gelas air/hari.',

            'Tambahkan sayuran minimal 1 porsi/hari.',

            'Konsumsi buah setiap hari.',

            'Perbanyak serat dari sayur dan buah.',

            'Variasi makanan masih kurang. Coba penuhi 5 kelompok makanan setiap hari.',
        ];

        // SAVE
        $analysis = MonthlyAnalysis::create([

            'user_id' => $userId,

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,

            'digestive_score' => $digestiveScore,

            'water_score' => round($waterScore),
            'nutrition_score' => round($nutritionScore),
            'poop_score' => round($poopScore),

            'status' => $status,

            'active_days' => $activeDays,

            'main_food_days' => $mainFoodDays,
            'side_dish_days' => $sideDishDays,
            'vegetable_days' => $vegetableDays,
            'fruit_days' => $fruitDays,
            'milk_days' => $milkDays,

            'normal_count' => $normalCount,
            'hard_count' => $hardCount,
            'soft_count' => $softCount,

            'weekly_trends' => $weeklyTrends,

            'diagnosis_details' => $diagnosisDetails,

            'doctor_suggestions' => $doctorSuggestions,
        ]);

        return response()->json([
            'message' => 'Diagnosis bulanan berhasil dibuat',
            'data' => $analysis
        ], 201);
    }

    // GET detail diagnosis
    public function show($id)
    {
        $analysis = MonthlyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        return response()->json([
            'message' => 'Detail diagnosis bulanan',
            'data' => $analysis
        ]);
    }

     // UPDATE diagnosis
    public function update(Request $request, $id)
    {
        $analysis = MonthlyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $validated = $request->validate([

            'digestive_score' =>
                'nullable|integer|min:0|max:100',

            'water_score' =>
                'nullable|integer|min:0|max:100',

            'nutrition_score' =>
                'nullable|integer|min:0|max:100',

            'poop_score' =>
                'nullable|integer|min:0|max:100',

            'status' =>
                'nullable|string',

            'active_days' =>
                'nullable|integer',

            'main_food_days' =>
                'nullable|integer',

            'side_dish_days' =>
                'nullable|integer',

            'vegetable_days' =>
                'nullable|integer',

            'fruit_days' =>
                'nullable|integer',

            'milk_days' =>
                'nullable|integer',

            'normal_count' =>
                'nullable|integer',

            'hard_count' =>
                'nullable|integer',

            'soft_count' =>
                'nullable|integer',

            'weekly_trends' =>
                'nullable|array',

            'diagnosis_details' =>
                'nullable|array',

            'doctor_suggestions' =>
                'nullable|array',
        ]);

        $analysis->update($validated);

        return response()->json([
            'message' => 'Diagnosis bulanan berhasil diupdate',
            'data' => $analysis
        ]);
    }

    // DELETE diagnosis
    public function destroy($id)
    {
        $analysis = MonthlyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $analysis->delete();

        return response()->json([
            'message' => 'Diagnosis bulanan berhasil dihapus'
        ]);
    }
}