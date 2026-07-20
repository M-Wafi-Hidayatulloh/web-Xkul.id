@extends('layouts.eduextra')

@section('title', 'Aktivitas Saya')

@section('content')
<section class="py-16">
    <div class="max-w-container-max mx-auto px-margin-desktop">
        <div class="mb-12">
            <h1 class="font-headline-lg text-headline-lg text-on-background mb-2">Aktivitas Saya</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Pantau dan kelola pendaftaran ekskul Anda.</p>
        </div>

        @forelse($registrations as $reg)
            @php $activity = $reg->extracurricular; @endphp
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden mb-6 flex flex-col md:flex-row">
                <div class="md:w-64 h-48 md:h-auto relative">
                    <img class="w-full h-full object-cover" src="{{ $activity->image_display }}" alt="{{ $activity->name }}">
                    <div class="absolute top-4 left-4">
                        <span class="bg-secondary-container text-on-secondary-container text-label-md px-3 py-1 rounded-full font-bold">{{ $activity->category }}</span>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-title-md text-title-md text-on-surface mb-2">{{ $activity->name }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-4">{{ $activity->description }}</p>
                        <div class="flex flex-wrap gap-4 mb-4">
                            <div class="flex items-center gap-2 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                <span class="font-body-md text-body-md">{{ $activity->schedule }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[18px]">group</span>
                                <span class="font-body-md text-body-md">{{ $activity->slots_left }} slots remaining</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-secondary-container text-on-secondary-container text-label-md px-3 py-1 rounded-full font-bold flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span> Registered
                        </span>
                        <form method="POST" action="{{ route('activities.destroy', $reg) }}" onsubmit="return confirm('Batalkan pendaftaran dari {{ $activity->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-error font-body-md text-body-md hover:underline flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px]">cancel</span> Cancel Registration
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-surface-container/30 border-2 border-dashed border-outline-variant rounded-xl flex flex-col items-center justify-center p-12 text-center">
                <div class="w-20 h-20 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-outline text-[40px]">assignment</span>
                </div>
                <h3 class="font-title-md text-title-md text-on-surface-variant mb-2">No Activities Yet</h3>
                <p class="font-body-md text-body-md text-on-surface-variant/70 mb-6">You haven't registered for any activities. Start exploring!</p>
                <a href="{{ route('home') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 transition-opacity inline-flex items-center gap-2">
                    Explore Activities <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        @endforelse
    </div>
</section>
@endsection
