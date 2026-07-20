<?php

namespace App\Http\Controllers;

use App\Models\StudentNotification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $registrations = collect();
        $waitingRegs = collect();
        $studentNotifs = collect();
        $unreadNotifCount = 0;
        if ($user && $user->role === 'student') {
            $registrations = $user->registrations()
                ->with('extracurricular')
                ->where('status', 'active')
                ->latest()
                ->get();
            $waitingRegs = $user->registrations()
                ->with('extracurricular')
                ->where('status', 'waiting')
                ->latest()
                ->get();
            $studentNotifs = StudentNotification::where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->get();
            $unreadNotifCount = StudentNotification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->count();
            StudentNotification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $todaySessions = $registrations->count();
        $newNotifications = $unreadNotifCount;
        $registeredCount = $registrations->count();
        $registeredClubs = $registrations;
        $scheduleItems = $registrations;

        return view('dashboard.index', compact(
            'user',
            'todaySessions',
            'newNotifications',
            'registeredCount',
            'registeredClubs',
            'scheduleItems',
            'waitingRegs',
            'studentNotifs'
        ));
    }
}
