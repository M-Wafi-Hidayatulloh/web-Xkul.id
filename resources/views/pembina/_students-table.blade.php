<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                <th class="px-6 py-4">SISWA</th>
                <th class="px-6 py-4">KELAS</th>
                <th class="px-6 py-4">NILAI</th>
                <th class="px-6 py-4">CATATAN</th>
                <th class="px-6 py-4 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @forelse($registrations as $reg)
                <tr class="hover:bg-surface-container-low/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-sm font-bold">{{ strtoupper(substr($reg->user->name, 0, 1)) }}</div>
                            <div>
                                <span class="font-body-md font-bold">{{ $reg->user->name }}</span>
                                <p class="text-xs text-on-surface-variant">{{ $reg->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $reg->user->class ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('pembina.students.score', $reg) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input type="number" name="score" value="{{ $reg->score }}" min="0" max="100" class="w-16 px-2 py-1 rounded border border-outline-variant text-sm text-center focus:border-primary focus:ring-1 outline-none" placeholder="-">
                            <button type="submit" class="text-primary text-xs font-bold hover:underline">Simpan</button>
                        </form>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('pembina.students.score', $reg) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="notes" value="{{ $reg->notes }}" class="w-32 px-2 py-1 rounded border border-outline-variant text-sm focus:border-primary focus:ring-1 outline-none" placeholder="Catatan..." maxlength="500">
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('pembina.students.remove', $reg) }}" onsubmit="return confirm('Keluarkan {{ $reg->user->name }} dari {{ $ex->name ?? $reg->extracurricular->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 px-2 py-1 rounded text-xs text-error hover:bg-error-container/10 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">person_remove</span> Keluarkan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">Belum ada siswa terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
