@props(['activity', 'isRegistered' => false])

@php
    $slotsLeft = $activity->slots_left;
    $percentage = $activity->slots_percentage;

    if ($isRegistered) {
        $strokeColor = '#00236f';
        $dashArray = $percentage . ', 100';
        $textColor = 'text-primary';
        $statusText = $slotsLeft . ' / ' . $activity->total_slots . ' Kursi Tersisa';
        $btnClass = 'w-full bg-surface-container-high text-on-surface-variant py-3 rounded-lg font-bold cursor-not-allowed';
        $btnText = 'Sudah Terdaftar';
        $disabled = true;
    } elseif ($slotsLeft <= 0) {
        $strokeColor = '#ba1a1a';
        $dashArray = '100, 100';
        $textColor = 'text-error';
        $statusText = 'Penuh';
        $btnClass = 'w-full bg-surface-container-high text-on-surface-variant py-3 rounded-lg font-bold cursor-not-allowed';
        $btnText = 'Pendaftaran Ditutup';
        $disabled = true;
    } else {
        $strokeColor = $slotsLeft <= 5 ? '#ba1a1a' : '#00236f';
        $dashArray = $percentage . ', 100';
        $textColor = $slotsLeft <= 5 ? 'text-error' : 'text-primary';
        $statusText = $slotsLeft . ' / ' . $activity->total_slots . ' Kursi Tersisa';
        $btnClass = 'w-full bg-primary text-on-primary py-3 rounded-lg font-bold hover:opacity-90 transition-opacity';
        $btnText = 'Gabung Aktivitas';
        $disabled = false;
    }
@endphp

<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden hover-lift transition-all hover:shadow-md club-card">
    <div class="h-48 relative overflow-hidden">
        <img class="w-full h-full object-cover" src="{{ $activity->image_display }}" alt="{{ $activity->name }}">
        <div class="absolute top-4 left-4">
            <span class="bg-secondary-container text-on-secondary-container text-label-md px-3 py-1 rounded-full font-bold">{{ $activity->category }}</span>
        </div>
    </div>
    <div class="p-6">
        <h3 class="font-title-md text-title-md text-on-surface mb-2">{{ $activity->name }}</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-4">{{ $activity->description }}</p>
        <div class="flex items-center justify-between mb-6">
            <div class="flex flex-col">
                <span class="text-label-md font-label-md text-on-surface-variant">Quota Status</span>
                <span class="text-title-md font-bold {{ $textColor }}">{{ $statusText }}</span>
            </div>
            <div class="w-16 h-16">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e2e8f0" stroke-width="3"></path>
                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="{{ $strokeColor }}" stroke-dasharray="{{ $dashArray }}" stroke-width="3"></path>
                </svg>
            </div>
        </div>
        @if($disabled || $isRegistered)
            <button class="{{ $btnClass }}" disabled>{{ $btnText }}</button>
        @else
            <form method="POST" action="{{ route('activities.store', $activity) }}">
                @csrf
                <button type="submit" class="{{ $btnClass }}">{{ $btnText }}</button>
            </form>
        @endif
    </div>
</div>
