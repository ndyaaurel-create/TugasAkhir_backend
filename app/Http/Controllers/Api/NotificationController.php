<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Notification;
use App\Models\WaterRecord;
use App\Models\FoodRecord;
use App\Models\PoopRecord;

class NotificationController extends Controller
{
    // Generate notification harian
    public function generateDailyNotifications()
    {
        $userId = Auth::id();

        $today = now()->toDateString();

        // HAPUS NOTIF HARI INI
        Notification::where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->delete();

        // WATER CHECK
        $waterToday = WaterRecord::where(
            'user_id',
            $userId
        )->whereDate('date', $today)
        ->sum('amount');

        if ($waterToday == 0) {

            Notification::create([

                'user_id' => $userId,

                'title' => 'Minum Air',

                'message' =>
                    'Anda belum minum air putih hari ini. Segera minum!',

                'type' => 'warning',

                'category' => 'water'
            ]);

        } elseif ($waterToday < 8000) {

            Notification::create([

                'user_id' => $userId,

                'title' => 'Kurang Air',

                'message' =>
                    'Anda kurang minum air putih hari ini. Masih perlu beberapa gelas lagi.',

                'type' => 'warning',

                'category' => 'water'
            ]);

        } else {

            Notification::create([

                'user_id' => $userId,

                'title' => 'Air Tercukupi',

                'message' =>
                    'Asupan air hari ini sudah tercukupi.',

                'type' => 'success',

                'category' => 'water'
            ]);
        }

        // POOP CHECK
        $poopToday = PoopRecord::where(
            'user_id',
            $userId
        )->whereDate('date', $today)
        ->get();

        if ($poopToday->count() == 0) {

            Notification::create([

                'user_id' => $userId,

                'title' => 'BAB Hari Ini',

                'message' =>
                    'Perbanyak konsumsi serat, anda belum BAB hari ini.',

                'type' => 'warning',

                'category' => 'poop'
            ]);

        } else {

            $normalPoop = $poopToday
                ->where('texture', 'Normal')
                ->count();

            Notification::create([

                'user_id' => $userId,

                'title' => 'BAB Normal',

                'message' =>
                    'BAB hari ini normal (' .
                    $normalPoop .
                    'x). Tetap jaga pola makan!',

                'type' => 'success',

                'category' => 'poop'
            ]);
        }

        // FOOD CHECK
        $foodRecords = FoodRecord::where(
            'user_id',
            $userId
        )->whereDate('date', $today)
        ->get();

        $foodToday = [];

        foreach ($foodRecords as $record) {

            foreach ($record->foods as $food) {

                $foodToday[] = $food['category'];
            }
        }

        $foodToday = array_unique($foodToday);

        $requiredCategories = [

            'makanan_pokok',

            'lauk_pauk',

            'sayur',

            'buah',

            'susu'
        ];

        $missingCategories = array_diff(
            $requiredCategories,
            $foodToday
        );

        $fulfilled = count($foodToday);

        // PROGRESS 4 SEHAT 5 SEMPURNA
        if (count($missingCategories) > 0) {

            Notification::create([

                'user_id' => $userId,

                'title' => '4 Sehat 5 Sempurna',

                'message' =>
                    count($missingCategories)
                    . ' kategori belum terpenuhi.',

                'type' => 'warning',

                'category' => 'food'
            ]);

            Notification::create([

                'user_id' => $userId,

                'title' => 'Lengkapi Gizi',

                'message' =>
                    'Lengkapi gizi: '
                    . implode(', ', $missingCategories)
                    . ' belum dikonsumsi hari ini.',

                'type' => 'warning',

                'category' => 'food'
            ]);
        }
    }

    // GET semua notification
    public function index()
    {
        $notifications = Notification::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        return response()->json([

            'message' =>
                'Data notifikasi berhasil diambil',

            'data' => $notifications
        ]);
    }

    // GET detail notification
    public function show($id)
    {
        $notification = Notification::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        return response()->json([

            'message' =>
                'Detail notifikasi',

            'data' => $notification
        ]);
    }

    // READ notification
    public function markAsRead($id)
    {
        $notification = Notification::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $notification->update([

            'is_read' => true
        ]);

        return response()->json([

            'message' =>
                'Notifikasi telah dibaca',

            'data' => $notification
        ]);
    }

    // DELETE notification
    public function destroy($id)
    {
        $notification = Notification::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $notification->delete();

        return response()->json([

            'message' =>
                'Notifikasi berhasil dihapus'
        ]);
    }
}