<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WaterRecord;
use Illuminate\Support\Facades\Auth;

class WaterRecordController extends Controller
{
    // Ambil semua record milik user
    public function index()
    {
        $user = Auth::user();
        $records = $user->waterRecords()->get();

        return response()->json($records);
    }

    // Tambah record baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'amount' => 'required|integer'
        ]);

        $cupsToLiter = 0.25;
        $data['liter'] = $data['amount'] * $cupsToLiter;

        $record = Auth::user()->waterRecords()->create($data);

        return response()->json([
            'message' => 'Air berhasil ditambahkan',
            'data' => $record
        ]);
    }

    // Total hari ini (buat UI atas)
    public function today()
    {
        $today = now()->toDateString();

        $total = Auth::user()
            ->waterRecords()
            ->where('date', $today)
            ->sum('liter');

        return response()->json([
            'date' => $today,
            'total_liter' => $total
        ]);
    }

    // Riwayat (Water Log)
    public function history()
    {
        $data = Auth::user()
            ->waterRecords()
            ->selectRaw('date, SUM(amount) as total_cups, SUM(liter) as total_liter')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return response()->json($data);
    }

    // Detail record
    public function show($id)
    {
        $record = Auth::user()->waterRecords()->findOrFail($id);

        return response()->json($record);
    }

    // Update record
    public function update(Request $request, $id)
    {
        $record = Auth::user()->waterRecords()->findOrFail($id);

        $data = $request->validate([
            'date' => 'sometimes|date',
            'amount' => 'nullable|integer'
        ]);

        if (isset($data['amount'])) {
            $cupsToLiter = 0.25;
            $data['liter'] = $data['amount'] * $cupsToLiter;
        }

        $record->update($data);

        return response()->json([
            'message' => 'Water record berhasil diperbarui',
            'record' => $record
        ]);
    }

    // Hapus record
    public function destroy($id)
    {
        $record = Auth::user()->waterRecords()->findOrFail($id);
        $record->delete();

        return response()->json([
            'message' => 'Water record berhasil dihapus'
        ]);
    }
}