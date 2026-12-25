<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // If user is authenticated, show dashboard
        if (auth()->check()) {
            $data = [
                'totalPatients' => Patient::where('user_id', auth()->id())->count(),
                'activePlans' => Patient::where('user_id', auth()->id())

                    ->count(),
                'todayVisits' => Visit::whereHas(
                    'patient',
                    fn($q) =>
                    $q->where('user_id', auth()->id())
                )->whereDate('created_at', today())->count(),
                // 'avgProgress' => Patient::where('user_id', auth()->id())
                //     ->avg('progress') ?? 0,
                'recentPatients' => Patient::where('user_id', auth()->id())
                    ->latest()
                    ->take(5)
                    ->get(),
                'recentCalculations' => Visit::whereHas(
                    'patient',
                    fn($q) =>
                    $q->where('user_id', auth()->id())
                )
                    ->with('patient')
                    ->latest()
                    ->take(5)
                    ->get(),
                'recentVisits' => Visit::whereHas(
                    'patient',
                    fn($q) =>
                    $q->where('user_id', auth()->id())
                )

                    ->whereDate('created_at', '<=', today())
                    ->with('patient')
                    ->latest('created_at')
                    ->take(3)
                    ->get(),

            ];
            // Count of non-admin users
            $nonAdminUsers = User::where('role', '!=', 'admin')->count();

            // Get all non-admin users with their subscription info
            $users = User::where('role', '!=', 'admin')
                ->with(['subscriptions.subscriptionPackage.subscriptionType'])
                ->get();

            return view('dashboard', $data, compact('nonAdminUsers', 'users'));
        }

        // If guest, show welcome page
        return view('welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }
}
