<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Extracurricular::where('is_open', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $sort = $request->get('sort', 'popular');
        match ($sort) {
            'az' => $query->orderBy('name'),
            'quota' => $query->orderByRaw('(total_slots - filled_slots) DESC'),
            default => $query->orderByDesc('filled_slots'),
        };

        $activities = $query->paginate(12)->withQueryString();

        $activities->load(['users' => function ($q) {
            $q->where('registrations.status', 'active');
        }]);

        $categories = Extracurricular::where('is_open', true)
            ->select('category')->distinct()->pluck('category');

        $user = Auth::user();
        $registeredIds = [];
        $waitingIds = [];
        if ($user && $user->role === 'student') {
            $registeredIds = $user->registrations()
                ->where('status', 'active')
                ->pluck('extracurricular_id')
                ->toArray();
            $waitingIds = $user->registrations()
                ->where('status', 'waiting')
                ->pluck('extracurricular_id')
                ->toArray();
        }

        return view('catalog.index', compact('activities', 'categories', 'registeredIds', 'waitingIds'));
    }
}
