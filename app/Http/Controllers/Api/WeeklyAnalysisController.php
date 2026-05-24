<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\WeeklyAnalysis;
use App\Models\WaterRecord;
use App\Models\FoodRecord;
use App\Models\PoopRecord;

class WeeklyAnalysisController extends Controller
{

    // GET semua analisis mingguan user
    public function index()
    {
        $analyses = WeeklyAnalysis::where('user_id', Auth::id())
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data analisis mingguan berhasil diambil',
            'data' => $analyses
        ]);
    }

    // POST generate analisis mingguan
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $userId = Auth::id();

        // WATER RECORD
        $waterRecords = WaterRecord::where('user_id', $userId)
            ->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ])
            ->get();

        $totalWater = $waterRecords->sum('amount');

        // target mingguan 14.000 ml
        $waterScore = min(100, ($totalWater / 14000) * 100);

        // FOOD RECORD
        $foodRecords = FoodRecord::where('user_id', $userId)
            ->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ])
            ->get();

        $mainFoodCount = $foodRecords
            ->where('category', 'Makanan Utama')
            ->count();

        $sideDishCount = $foodRecords
            ->where('category', 'Lauk')
            ->count();

        $vegetableCount = $foodRecords
            ->where('category', 'Sayur')
            ->count();

        $fruitCount = $foodRecords
            ->where('category', 'Buah')
            ->count();

        $milkCount = $foodRecords
            ->where('category', 'Susu')
            ->count();

        $nutritionScore = min(
            100,
            (
                $vegetableCount +
                $fruitCount +
                $milkCount
            ) * 10
        );

        // POOP RECORD
        $poopRecords = PoopRecord::where('user_id', $userId)
            ->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ])
            ->get();

        $hardCount = $poopRecords
            ->where('texture', 'Keras')
            ->count();

        $normalCount = $poopRecords
            ->where('texture', 'Normal')
            ->count();

        $softCount = $poopRecords
            ->where('texture', 'Lembek')
            ->count();

        $poopScore = min(100, $normalCount * 15);

        // FINAL SCORE
        $digestiveScore = round(
            ($waterScore + $nutritionScore + $poopScore) / 3
        );

        // STATUS
        if ($digestiveScore >= 80) {

            $status = 'Baik';

        } elseif ($digestiveScore >= 50) {

            $status = 'Cukup';

        } else {

            $status = 'Buruk';
        }

        // DIAGNOSIS
        if ($status == 'Baik') {

            $diagnosis =
                'Kesehatan pencernaan sangat baik minggu ini.';

        } elseif ($status == 'Cukup') {

            $diagnosis =
                'Kesehatan pencernaan cukup baik tetapi masih perlu perhatian.';

        } else {

            $diagnosis =
                'Asupan air, nutrisi, atau pola BAB masih kurang optimal.';
        }

        // SAVE
        $analysis = WeeklyAnalysis::create([

            'user_id' => $userId,

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,

            'digestive_score' => $digestiveScore,

            'water_score' => round($waterScore),
            'nutrition_score' => round($nutritionScore),
            'poop_score' => round($poopScore),

            'status' => $status,
            'diagnosis' => $diagnosis,

            'hard_count' => $hardCount,
            'normal_count' => $normalCount,
            'soft_count' => $softCount,

            'main_food_count' => $mainFoodCount,
            'side_dish_count' => $sideDishCount,
            'vegetable_count' => $vegetableCount,
            'fruit_count' => $fruitCount,
            'milk_count' => $milkCount,
        ]);

        return response()->json([
            'message' => 'Analisis mingguan berhasil dibuat',
            'data' => $analysis
        ], 201);
    }

    // GET detail analisis
    public function show($id)
    {
        $analysis = WeeklyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        return response()->json([
            'message' => 'Detail analisis mingguan',
            'data' => $analysis
        ]);
    }

    // update analisis (misal untuk koreksi manual)
    public function update(Request $request, $id)
    {
        $analysis = WeeklyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $validated = $request->validate([

            'digestive_score' => 'nullable|integer|min:0|max:100',
            'water_score' => 'nullable|integer|min:0|max:100',
            'nutrition_score' => 'nullable|integer|min:0|max:100',
            'poop_score' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|string',
            'diagnosis' => 'nullable|string',
        ]);

        $analysis->update($validated);

        return response()->json([
            'message' => 'Analisis mingguan berhasil diupdate',
            'data' => $analysis
        ]);
    }

    // DELETE analisis 
    public function destroy($id)
    {
        $analysis = WeeklyAnalysis::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $analysis->delete();

        return response()->json([
            'message' => 'Analisis mingguan berhasil dihapus'
        ]);
    }
}