@extends('layouts.eduextra')

@section('title', 'Jadwal')

@section('content')
<section class="py-16">
    <div class="max-w-container-max mx-auto px-margin-desktop">
        <div class="mb-12">
            <h1 class="font-headline-lg text-headline-lg text-on-background mb-2">Jadwal Kegiatan</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Lihat jadwal ekskul Anda secara ringkas.</p>
        </div>

        @if($registrations->isEmpty())
            <div class="bg-surface-container/30 border-2 border-dashed border-outline-variant rounded-xl flex flex-col items-center justify-center p-12 text-center">
                <div class="w-20 h-20 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-outline text-[40px]">calendar_month</span>
                </div>
                <h3 class="font-title-md text-title-md text-on-surface-variant mb-2">Belum Ada Jadwal</h3>
                <p class="font-body-md text-body-md text-on-surface-variant/70 mb-6">Daftar ekskul dulu untuk melihat jadwal Anda di sini.</p>
                <a href="{{ route('home') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 transition-opacity inline-flex items-center gap-2">
                    Jelajahi Ekskul <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        @else
            <div class="grid gap-6">
                @foreach($registrations as $reg)
                    @php $activity = $reg->extracurricular; @endphp
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col md:flex-row md:items-center gap-4">
                        <div class="flex-1">
                            <h3 class="font-title-md text-title-md text-on-surface mb-1">{{ $activity->name }}</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant">{{ $activity->description }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="flex items-center gap-1 text-on-surface-variant font-body-md text-body-md">
                                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                {{ $activity->schedule }}
                            </span>
                            <span class="px-3 py-1 bg-secondary-container text-on-secondary-container text-label-md rounded-full font-bold">{{ $activity->category }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
