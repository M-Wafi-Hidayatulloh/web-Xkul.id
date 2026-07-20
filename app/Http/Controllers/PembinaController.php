<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Extracurricular;
use App\Models\Registration;
use App\Models\StudentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembinaController extends Controller
{
    private function getManagedExkul()
    {
        $user = Auth::user();
        if ($user->role !== 'pembina') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        if (!$user->extracurricular_id) {
            return null;
        }
        return Extracurricular::findOrFail($user->extracurricular_id);
    }

    public function dashboard()
    {
        $ex = $this->getManagedExkul();
        if ($ex) {
            $activeStudents = Registration::where('extracurricular_id', $ex->id)->where('status', 'active')->count();
            $waitingCount = Registration::where('extracurricular_id', $ex->id)->where('status', 'waiting')->count();
            $totalSlots = $ex->total_slots;
            $filledSlots = $ex->filled_slots;
        } else {
            $activeStudents = Registration::where('status', 'active')->count();
            $waitingCount = Registration::where('status', 'waiting')->count();
            $totalSlots = Extracurricular::sum('total_slots');
            $filledSlots = Extracurricular::sum('filled_slots');
        }
        $extracurriculars = $ex ? collect([$ex]) : Extracurricular::withCount('registrations')->get();
        return view('pembina.dashboard', compact('ex', 'activeStudents', 'waitingCount', 'totalSlots', 'filledSlots', 'extracurriculars'));
    }

    public function students()
    {
        $ex = $this->getManagedExkul();
        $query = Registration::with(['user', 'extracurricular'])->where('status', 'active');
        if ($ex) $query->where('extracurricular_id', $ex->id);
        $registrations = $query->latest()->get();
        return view('pembina.students', compact('ex', 'registrations'));
    }

    public function updateScore(Request $request, Registration $registration)
    {
        $ex = $this->getManagedExkul();
        if ($ex && $registration->extracurricular_id !== $ex->id) abort(403);

        $validated = $request->validate([
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $registration->update($validated);
        return back()->with('success', 'Nilai berhasil diperbarui untuk ' . $registration->user->name . '.');
    }

    public function removeMember(Registration $registration)
    {
        $ex = $this->getManagedExkul();
        if ($ex && $registration->extracurricular_id !== $ex->id) abort(403);

        $exkul = $registration->extracurricular;
        $user = $registration->user;
        $exkul->decrement('filled_slots');
        $registration->delete();

        StudentNotification::create([
            'user_id' => $user->id,
            'message' => "Anda telah dikeluarkan dari {$exkul->name} oleh pembina.",
        ]);

        $nextWaiting = Registration::where('extracurricular_id', $exkul->id)
            ->where('status', 'waiting')->orderBy('created_at')->first();
        if ($nextWaiting) {
            $nextWaiting->update(['status' => 'active', 'registered_at' => now()]);
            $exkul->increment('filled_slots');
            StudentNotification::create([
                'user_id' => $nextWaiting->user_id,
                'message' => "Selamat! Anda telah dipromosikan dari waiting list ke {$exkul->name}.",
            ]);
        }
        return back()->with('success', "{$user->name} berhasil dikeluarkan dari {$exkul->name}.");
    }

    public function notifyForm()
    {
        $ex = $this->getManagedExkul();
        $query = Registration::with('user')->where('status', 'active');
        if ($ex) $query->where('extracurricular_id', $ex->id);
        $students = $query->get()->pluck('user');
        return view('pembina.notify', compact('ex', 'students'));
    }

    public function sendNotification(Request $request)
    {
        $ex = $this->getManagedExkul();

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $query = Registration::where('user_id', $validated['user_id'])->where('status', 'active');
        if ($ex) $query->where('extracurricular_id', $ex->id);
        $reg = $query->exists();

        if (!$reg) return back()->with('error', 'Siswa tidak terdaftar.');

        StudentNotification::create([
            'user_id' => $validated['user_id'],
            'message' => $validated['message'],
        ]);
        return back()->with('success', 'Notifikasi berhasil dikirim.');
    }

    public function sendNotificationToAll(Request $request)
    {
        $ex = $this->getManagedExkul();

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $query = Registration::where('status', 'active');
        if ($ex) $query->where('extracurricular_id', $ex->id);
        $students = $query->get();

        foreach ($students as $reg) {
            StudentNotification::create([
                'user_id' => $reg->user_id,
                'message' => $validated['message'],
            ]);
        }
        return back()->with('success', 'Notifikasi berhasil dikirim ke semua anggota.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('pembina.profile', compact('user'));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $user = Auth::user();

        if ($user->avatar && str_starts_with($user->avatar, '/storage/avatars/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar));
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => Storage::url($path)]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
