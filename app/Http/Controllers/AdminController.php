<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Extracurricular;
use App\Models\Registration;
use App\Models\StudentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function managedId()
    {
        $admin = Auth::user();
        if ($admin && $admin->extracurricular_id && $admin->role === 'admin') {
            return $admin->extracurricular_id;
        }
        return null;
    }

    private function scope($query)
    {
        $id = $this->managedId();
        if ($id) {
            return $query->where('extracurricular_id', $id);
        }
        return $query;
    }

    public function index()
    {
        $managedId = $this->managedId();

        if ($managedId) {
            $ex = Extracurricular::find($managedId);
            $totalStudents = Registration::where('extracurricular_id', $managedId)
                ->where('status', 'active')->distinct('user_id')->count('user_id');
            $totalExtracurriculars = 1;
            $totalRegistrations = Registration::where('extracurricular_id', $managedId)->count();
            $recentRegistrations = Registration::where('extracurricular_id', $managedId)
                ->where('created_at', '>=', now()->subWeek())->count();
            $extracurriculars = collect([$ex]);
            $recentActivities = Registration::with(['user', 'extracurricular'])
                ->where('extracurricular_id', $managedId)->latest()->take(4)->get();
        } else {
            $activeStudentIds = Registration::where('status', 'active')->distinct('user_id')->pluck('user_id');
            $totalStudents = $activeStudentIds->count();
            $totalExtracurriculars = Extracurricular::count();
            $totalRegistrations = Registration::where('status', 'active')->count();
            $recentRegistrations = Registration::where('status', 'active')
                ->where('created_at', '>=', now()->subWeek())->count();
            $extracurriculars = Extracurricular::all();
            $recentActivities = Registration::with(['user', 'extracurricular'])
                ->where('status', 'active')->latest()->take(4)->get();
        }

        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();

        $regPeriodEnd = session('reg_period_end');
        $regPeriodActive = $regPeriodEnd && now()->lessThan($regPeriodEnd);
        $regDaysLeft = $regPeriodActive ? now()->diffInDays($regPeriodEnd) : 0;

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalStudents', 'totalExtracurriculars',
            'totalRegistrations', 'recentRegistrations', 'extracurriculars', 'recentActivities',
            'managedId', 'regPeriodActive', 'regDaysLeft'
        ));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function extracurriculars()
    {
        $managedId = $this->managedId();
        $extracurriculars = $managedId ? Extracurricular::where('id', $managedId)->get() : Extracurricular::all();
        return view('admin.extracurriculars', compact('extracurriculars'));
    }

    public function registrations()
    {
        $registrations = $this->scope(Registration::with(['user', 'extracurricular']))->latest()->get();
        return view('admin.registrations', compact('registrations'));
    }

    public function createExtracurricular()
    {
        return view('admin.extracurriculars-create');
    }

    public function storeExtracurricular(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'schedule' => 'required|string|max:255',
            'total_slots' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = Storage::url($request->file('image')->store('extracurriculars', 'public'));
        }

        $ex = Extracurricular::create($validated);

        if ($this->managedId()) {
            return redirect()->route('admin.extracurriculars')->with('success', 'Ekskul berhasil dibuat.');
        }

        return redirect()->route('admin.extracurriculars')->with('success', 'Ekskul berhasil dibuat.');
    }

    public function editExtracurricular(Extracurricular $extracurricular)
    {
        return view('admin.extracurriculars-edit', compact('extracurricular'));
    }

    public function updateExtracurricular(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'schedule' => 'required|string|max:255',
            'total_slots' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_open' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($extracurricular->image_url && str_contains($extracurricular->image_url, '/storage/extracurriculars/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $extracurricular->image_url));
            }
            $validated['image_url'] = Storage::url($request->file('image')->store('extracurriculars', 'public'));
        }

        $extracurricular->update($validated);

        return redirect()->route('admin.extracurriculars')->with('success', 'Ekskul berhasil diperbarui.');
    }

    public function destroyExtracurricular(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return redirect()->route('admin.extracurriculars')->with('success', 'Ekskul berhasil dihapus.');
    }

    public function schedule()
    {
        $managedId = $this->managedId();
        $extracurriculars = $managedId
            ? Extracurricular::where('id', $managedId)->withCount('registrations')->get()
            : Extracurricular::withCount('registrations')->get();
        $totalSessions = $extracurriculars->count();
        $totalRegistrations = $this->scope(Registration::where('status', 'active'))->count();
        $popular = $extracurriculars->sortByDesc('registrations_count')->first();

        return view('admin.schedule', compact('extracurriculars', 'totalSessions', 'totalRegistrations', 'popular'));
    }

    public function exportSchedule()
    {
        $managedId = $this->managedId();
        $extracurriculars = $managedId
            ? Extracurricular::where('id', $managedId)->withCount('registrations')->get()
            : Extracurricular::withCount('registrations')->get();

        $csv = "Nama Ekskul,Kategori,Jadwal,Kuota,Terisi,Status\n";
        foreach ($extracurriculars as $ex) {
            $status = $ex->slots_left <= 0 ? 'Penuh' : ($ex->is_open ? 'Aktif' : 'Tutup');
            $csv .= "\"{$ex->name}\",{$ex->category},\"{$ex->schedule}\",{$ex->total_slots},{$ex->filled_slots},{$status}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="jadwal-ekskul-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function printSchedule()
    {
        $managedId = $this->managedId();
        $extracurriculars = $managedId
            ? Extracurricular::where('id', $managedId)->withCount('registrations')->get()
            : Extracurricular::withCount('registrations')->get();
        $totalSessions = $extracurriculars->count();
        $totalRegistrations = $managedId
            ? Registration::where('extracurricular_id', $managedId)->where('status', 'active')->count()
            : Registration::where('status', 'active')->count();

        return view('admin.schedule-print', compact('extracurriculars', 'totalSessions', 'totalRegistrations'));
    }

    public function analytics()
    {
        $managedId = $this->managedId();
        $totalStudents = User::where('role', 'student')->count();
        $totalExtracurriculars = $managedId ? 1 : Extracurricular::count();
        $totalRegistrations = $this->scope(Registration::where('status', 'active'))->count();
        $averageAttendance = 94.2;

        $categoryDistribution = $managedId
            ? Extracurricular::where('id', $managedId)->selectRaw('category, COUNT(*) as count')->groupBy('category')->pluck('count', 'category')
            : Extracurricular::selectRaw('category, COUNT(*) as count')->groupBy('category')->pluck('count', 'category');

        $extracurriculars = ($managedId
            ? Extracurricular::where('id', $managedId)
            : Extracurricular::query())
            ->withCount('registrations')->orderByDesc('registrations_count')->get();

        return view('admin.analytics', compact(
            'totalStudents', 'totalExtracurriculars', 'totalRegistrations',
            'averageAttendance', 'categoryDistribution', 'extracurriculars'
        ));
    }

    public function exportAnalytics()
    {
        $managedId = $this->managedId();
        $extracurriculars = $managedId
            ? Extracurricular::where('id', $managedId)->withCount('registrations')->get()
            : Extracurricular::withCount('registrations')->get();

        $csv = "Nama Ekskul,Kategori,Jadwal,Kuota,Terisi,Sisa,Status\n";
        foreach ($extracurriculars as $ex) {
            $status = $ex->slots_left <= 0 ? 'Penuh' : ($ex->is_open ? 'Aktif' : 'Tutup');
            $csv .= "\"{$ex->name}\",{$ex->category},\"{$ex->schedule}\",{$ex->total_slots},{$ex->filled_slots},{$ex->slots_left},{$status}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-ekskul-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function printAnalytics()
    {
        $managedId = $this->managedId();
        $totalStudents = User::where('role', 'student')->count();
        $totalExtracurriculars = $managedId ? 1 : Extracurricular::count();
        $totalRegistrations = $this->scope(Registration::where('status', 'active'))->count();
        $extracurriculars = ($managedId
            ? Extracurricular::where('id', $managedId)
            : Extracurricular::query())
            ->withCount('registrations')->orderByDesc('registrations_count')->get();

        return view('admin.analytics-print', compact(
            'totalStudents', 'totalExtracurriculars', 'totalRegistrations', 'extracurriculars'
        ));
    }

    public function directory()
    {
        $managedId = $this->managedId();

        $students = User::where('role', 'student');
        if ($managedId) {
            $studentIds = Registration::where('extracurricular_id', $managedId)
                ->where('status', 'active')
                ->pluck('user_id');
            $students = $students->whereIn('id', $studentIds);
        } else {
            $studentIds = Registration::where('status', 'active')->pluck('user_id');
            $students = $students->whereIn('id', $studentIds);
        }
        $students = $students
            ->withCount('registrations')
            ->with(['registrations' => function ($q) use ($managedId) {
                $q->with('extracurricular');
                if ($managedId) $q->where('extracurricular_id', $managedId);
            }])
            ->get();

        $extracurriculars = $managedId
            ? Extracurricular::where('id', $managedId)->withCount(['registrations', 'users' => function ($q) {
                $q->where('status', 'active');
            }])->with(['users' => function ($q) {
                $q->where('registrations.status', 'active');
            }])->get()
            : Extracurricular::withCount(['registrations', 'users' => function ($q) {
                $q->where('status', 'active');
            }])->with(['users' => function ($q) {
                $q->where('registrations.status', 'active');
            }])->get();

        $totalResults = $students->count() + $extracurriculars->count();

        return view('admin.directory', compact('students', 'extracurriculars', 'totalResults'));
    }

    public function removeMember(Extracurricular $extracurricular, User $user)
    {
        $registration = Registration::where('extracurricular_id', $extracurricular->id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->firstOrFail();

        $extracurricular->decrement('filled_slots');
        $registration->delete();

        StudentNotification::create([
            'user_id' => $user->id,
            'message' => "Anda telah dikeluarkan dari {$extracurricular->name}.",
        ]);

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

        return back()->with('success', "{$user->name} berhasil dikeluarkan dari {$extracurricular->name}.");
    }

    public function allActivities()
    {
        $managedId = $this->managedId();
        $query = Registration::with(['user', 'extracurricular']);
        if ($managedId) $query->where('extracurricular_id', $managedId);
        $activities = $query->latest()->paginate(20);

        return view('admin.activities', compact('activities', 'managedId'));
    }

    public function removeStudent(User $user)
    {
        if ($user->role !== 'student') {
            return back()->with('error', 'Hanya siswa yang bisa dikeluarkan.');
        }

        foreach ($user->registrations()->where('status', 'active')->get() as $reg) {
            $reg->extracurricular->decrement('filled_slots');
            $reg->update(['status' => 'cancelled']);
        }

        StudentNotification::create([
            'user_id' => $user->id,
            'message' => 'Akun Anda telah dinonaktifkan oleh admin. Silakan hubungi admin untuk informasi lebih lanjut.',
        ]);

        return back()->with('success', "{$user->name} berhasil dikeluarkan dari sistem. Akun tetap tersimpan.");
    }

    public function destroyRegistration(Registration $registration)
    {
        if ($registration->status === 'active') {
            return back()->with('error', 'Tidak bisa menghapus pendaftaran aktif. Keluarkan siswa terlebih dahulu.');
        }

        $registration->delete();

        return back()->with('success', 'Riwayat pendaftaran berhasil dihapus.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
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
