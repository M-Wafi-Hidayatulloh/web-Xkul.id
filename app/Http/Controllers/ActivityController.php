<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Registration;
use App\Models\StudentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function store(Request $request, Extracurricular $extracurricular)
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Hanya siswa yang bisa mendaftar ekskul.');
        }

        $validated = $request->validate([
            'class' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:20'],
            'major' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $user->update([
            'class' => $validated['class'],
            'phone' => $validated['phone'],
            'major' => $validated['major'],
            'address' => $validated['address'],
        ]);

        $existing = Registration::where('user_id', $user->id)
            ->where('extracurricular_id', $extracurricular->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'active') {
                return back()->with('error', 'Anda sudah terdaftar di aktivitas ini.');
            }
            if ($existing->status === 'waiting') {
                return back()->with('error', 'Anda sudah di waiting list aktivitas ini.');
            }
            if ($extracurricular->slots_left <= 0) {
                $existing->update([
                    'status' => 'waiting',
                    'registered_at' => now(),
                    'reason' => $validated['reason'],
                ]);
                return redirect()->route('dashboard')->with('success', 'Kuota penuh! Anda masuk waiting list.');
            }
            $existing->update([
                'status' => 'active',
                'registered_at' => now(),
                'reason' => $validated['reason'],
            ]);
            $extracurricular->increment('filled_slots');
            return redirect()->route('dashboard')->with('success', 'Berhasil mendaftar ulang aktivitas!');
        }

        if ($extracurricular->slots_left <= 0) {
            Registration::create([
                'user_id' => $user->id,
                'extracurricular_id' => $extracurricular->id,
                'status' => 'waiting',
                'registered_at' => now(),
                'reason' => $validated['reason'],
            ]);

            return redirect()->route('dashboard')->with('success', 'Kuota penuh! Anda masuk waiting list.');
        }

        Registration::create([
            'user_id' => $user->id,
            'extracurricular_id' => $extracurricular->id,
            'status' => 'active',
            'registered_at' => now(),
            'reason' => $validated['reason'],
        ]);

        $extracurricular->increment('filled_slots');

        return redirect()->route('dashboard')->with('success', 'Berhasil mendaftar aktivitas!');
    }

    public function leave(Extracurricular $extracurricular)
    {
        $user = Auth::user();

        $registration = Registration::where('user_id', $user->id)
            ->where('extracurricular_id', $extracurricular->id)
            ->whereIn('status', ['active', 'waiting'])
            ->firstOrFail();

        $wasActive = $registration->status === 'active';
        if ($wasActive) {
            $extracurricular->decrement('filled_slots');
        }
        $registration->delete();

        $nextWaiting = Registration::where('extracurricular_id', $extracurricular->id)
            ->where('status', 'waiting')
            ->orderBy('created_at')
            ->first();

        if ($nextWaiting) {
            $nextWaiting->update(['status' => 'active', 'registered_at' => now()]);
            $extracurricular->increment('filled_slots');
            StudentNotification::create([
                'user_id' => $nextWaiting->user_id,
                'message' => "Selamat! Anda telah dipromosikan dari waiting list ke {$extracurricular->name}. Silakan cek dashboard Anda.",
            ]);
        }

        $msg = $wasActive
            ? "Anda telah keluar dari {$extracurricular->name}."
            : "Waiting list untuk {$extracurricular->name} telah dibatalkan.";
        return redirect()->route('dashboard')->with('success', $msg);
    }

    public function members(Extracurricular $extracurricular)
    {
        $students = $extracurricular->users()
            ->where('registrations.status', 'active')
            ->get()
            ->map(function ($u) {
                return [
                    'name' => $u->name,
                    'class' => $u->class ?? '-',
                    'major' => $u->major ?? '',
                    'initials' => strtoupper(substr($u->name, 0, 1)),
                ];
            });

        return response()->json($students);
    }
}
