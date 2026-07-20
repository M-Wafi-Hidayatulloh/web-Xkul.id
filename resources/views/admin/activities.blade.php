@extends('layouts.admin')

@section('title', 'Semua Aktivitas')
@section('page-title', 'Semua Aktivitas')

@section('content')
<div class="p-gutter">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-title-md text-title-md">Aktivitas Terbaru</h3>
            <span class="font-label-md text-label-md text-on-surface-variant">{{ $activities->total() }} total</span>
        </div>
        <div class="space-y-4">
            @forelse($activities as $activity)
                <div class="flex gap-4 p-4 rounded-lg hover:bg-surface-container-low transition-colors">
                    <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-on-secondary-container text-sm">person_add</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-body-md text-body-md">
                            <span class="font-bold">{{ $activity->user->name ?? 'Siswa' }}</span>
                            {{ $activity->status === 'active' ? 'bergabung dengan' : 'membatalkan' }}
                            <span class="font-bold">{{ $activity->extracurricular->name ?? 'Ekskul' }}</span>
                        </p>
                        <p class="text-[12px] text-on-surface-variant mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded font-medium {{ $activity->status === 'active' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant' }}">
                        {{ $activity->status === 'active' ? 'Mendaftar' : 'Membatalkan' }}
                    </span>
                </div>
            @empty
                <div class="text-center py-8 text-on-surface-variant">Belum ada aktivitas</div>
            @endforelse
        </div>
        @if($activities->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
