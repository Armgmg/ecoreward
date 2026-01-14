<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $dashboardData = [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'joined_date' => $user->created_at->format('d M Y'),
            ],
            'statistics' => [
                'total_scans' => 0,
                'total_transactions' => 0,
                'total_points' => 0,
                'total_earnings' => 0,
            ],
            'recent_activities' => [],
            'greeting' => $this->getGreeting(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Dashboard data retrieved successfully',
            'data' => $dashboardData
        ]);
    }

    private function getGreeting()
    {
        $hour = now()->format('H');
        
        if ($hour >= 5 && $hour < 12) {
            return 'Selamat Pagi';
        } elseif ($hour >= 12 && $hour < 15) {
            return 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            return 'Selamat Sore';
        } else {
            return 'Selamat Malam';
        }
    }
}