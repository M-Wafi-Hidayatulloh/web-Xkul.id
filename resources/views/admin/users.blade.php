@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                <th class="px-6 py-4">NAMA</th>
                <th class="px-6 py-4">EMAIL</th>
                <th class="px-6 py-4">ROLE</th>
                <th class="px-6 py-4">BERGABUNG</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @forelse($users as $user)
                <tr class="hover:bg-surface-container-low/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($user->avatar)
                                <img class="w-8 h-8 rounded-full object-cover" src="{{ $user->avatar }}" alt="{{ $user->name }}">
                            @else
                                <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-sm font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            @endif
                            <span class="font-body-md font-bold">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $user->role === 'admin' ? 'bg-primary-container/30 text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">Tidak ada pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
