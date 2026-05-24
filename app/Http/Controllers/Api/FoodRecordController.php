<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodRecord;
use Illuminate\Support\Facades\Auth;

class FoodRecordController extends Controller
{
    // Ambil semua data (untuk dashboard)
    public function index()
    {
        $records = Auth::user()->foodRecords()->get();
        return response()->json($records);
    }

    // Tambah makanan
    public function store(Request $request)
    {
          $data = $request->validate([
            'foods' => 'required|array',
            'foods.*.name' => 'required|string',
            'foods.*.category' => 'required|in:makanan_pokok,lauk_pauk,susu,buah,sayur',
            'date' => 'required|date',
            'time' => 'nullable'
        ]);

        $record = Auth::user()->foodRecords()->create([
            'foods' => $data['foods'],
            'date' => $data['date'],
            'time' => $data['time'] ?? null,
        ]);

        return response()->json([
            'message' => 'Makanan berhasil ditambahkan',
            'data' => $record
        ]);
    }

    // Ambil 1 data berdasarkan id
    public function show($id)
    {
        $record = Auth::user()
            ->foodRecords()
            ->findOrFail($id);

        return response()->json($record);
    }

    // Ambil berdasarkan hari (untuk Riwayat Mingguan)
    public function byDate($date)
    {
        $records = Auth::user()
            ->foodRecords()
            ->where('date', $date)
            ->get();

        return response()->json($records);
    }

    // Update
    public function update(Request $request, $id)
    {
        $record = Auth::user()->foodRecords()->findOrFail($id);

        $data = $request->validate([
            'foods' => 'required|array',
            'foods.*.name' => 'required|string',
            'foods.*.category' => 'required|in:makanan_pokok,lauk_pauk,susu,buah,sayur',
            'date' => 'required|date',
            'time' => 'nullable'
        ]);

        $record->update([
            'foods' => $data['foods'],
            'date' => $data['date'],
            'time' => $data['time'] ?? null,
        ]);

        return response()->json([
            'message' => 'Berhasil update',
            'data' => $record
        ]);
    }

    // Delete
    public function destroy($id)
    {
        $record = Auth::user()->foodRecords()->findOrFail($id);
        $record->delete();

        return response()->json([
            'message' => 'Food Record berhasil dihapus'
        ]);
    }
}