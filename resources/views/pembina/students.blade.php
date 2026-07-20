@extends('layouts.pembina')

@section('title', 'Nilai Siswa' . ($ex ? ' - ' . $ex->name : ''))
@section('page-title', 'Nilai Siswa' . ($ex ? ' - ' . $ex->name : ''))

@section('content')
<div class="p-gutter">
@if($ex)
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-outline-variant">
            <h3 class="font-title-md text-title-md text-on-surface">{{ $ex->name }}</h3>
            <p class="text-sm text-on-surface-variant">{{ $registrations->count() }} siswa aktif</p>
        </div>
        @include('pembina._students-table', ['registrations' => $registrations, 'ex' => $ex])
    </div>
@else
    @php $grouped = $registrations->groupBy(fn($r) => $r->extracurricular->name); @endphp
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-headline-lg text-headline-lg text-primary">Nilai Siswa</h2>
        <p class="text-sm text-on-surface-variant">{{ $registrations->count() }} total siswa aktif</p>
    </div>
    <div class="space-y-6">
        @foreach($grouped as $exName => $regs)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
                <div class="px-6 py-3 border-b border-outline-variant bg-surface-container-low/50">
                    <h3 class="font-title-md text-title-md text-on-surface">{{ $exName }}</h3>
                    <p class="text-xs text-on-surface-variant">{{ $regs->count() }} siswa</p>
                </div>
                @include('pembina._students-table', ['registrations' => $regs, 'ex' => $regs->first()->extracurricular])
            </div>
        @endforeach
        @if($grouped->isEmpty())
            <div class="text-center py-12 text-on-surface-variant">Belum ada siswa terdaftar.</div>
        @endif
    </div>
@endif
</div>
@endsection
