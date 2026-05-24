<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PoopRecord;
use Illuminate\Support\Facades\Auth;

class PoopRecordController extends Controller
{
    // Get semua data
    public function index()
    {
        return response()->json(
            Auth::user()->poopRecords()->orderBy('date', 'desc')->get()
        );
    }


    // Tambah record baru (1 hari = 1 record)
    public function store(Request $request)
{
    $user = Auth::user();

    // kalau input banyak (array)
    if (isset($request[0])) {

        $results = [];

        foreach ($request->all() as $item) {

            $data = validator($item, [
                'date' => 'required|date',
                'texture' => 'nullable|string',
                'pain_level' => 'nullable|integer',
                'blood' => 'nullable|boolean',
                'frequency' => 'nullable|integer',
            ])->validate();

            // cek apakah tanggal sudah ada
            $record = $user->poopRecords()
                ->where('date', $data['date'])
                ->first();

            if ($record) {
                $record->update($data);
            } else {
                $record = $user->poopRecords()->create($data);
            }

            $results[] = $record;
        }

        return response()->json([
            'message' => 'Bulk data berhasil diproses',
            'data' => $results
        ]);
    }

    // kalau 1 data (tetap jalan seperti sebelumnya)
    $data = $request->validate([
        'date' => 'required|date',
        'texture' => 'nullable|string',
        'pain_level' => 'nullable|integer',
        'blood' => 'nullable|boolean',
        'frequency' => 'nullable|integer',
    ]);

    $record = $user->poopRecords()
        ->where('date', $data['date'])
        ->first();

    if ($record) {
        $record->update($data);
    } else {
        $record = $user->poopRecords()->create($data);
    }

    return response()->json([
        'message' => 'Poop berhasil ditambahkan',
        'record' => $record
    ]);
}

    // Detail record
    public function show($id)
    {
        $record = Auth::user()->poopRecords()->findOrFail($id);
        return response()->json($record);
    }

    // Update record
    public function update(Request $request, $id)
    {
        $record = Auth::user()->poopRecords()->findOrFail($id);

        $data = $request->validate([
            'date' => 'required|date',
            'texture' => 'nullable|string',
            'pain_level' => 'nullable|integer',
            'blood' => 'nullable|boolean',
            'frequency' => 'nullable|integer',
        ]);

        $record->update($data);

        return response()->json([
            'message' => 'Record berhasil diperbarui',
            'record' => $record
        ]);
    }

    // Hapus record
    public function destroy($id)
    {
        $record = Auth::user()->poopRecords()->findOrFail($id);
        $record->delete();

        return response()->json(['message' => 'Poop Record berhasil dihapus']);
    }

     // Data hari ini
    public function today()
    {
        $today = now()->toDateString();

        $record = Auth::user()
            ->poopRecords()
            ->where('date', $today)
            ->first();

        return response()->json([
            'frequency' => $record?->frequency ?? 0,
            'status' => $record?->texture ?? null,
            'blood' => $record?->blood ?? false
        ]);
    }

    // Riwayat (untuk log & analisis)
    public function history()
    {
        return response()->json(
            Auth::user()
                ->poopRecords()
                ->orderBy('date', 'desc')
                ->get()
        );
    }
}