@props(['riwayat' => null])

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Tanggal</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Komputer</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Jenis</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Mulai</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Selesai</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Durasi</th>
                <th class="px-6 py-2 text-left font-semibold text-gray-600">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @forelse ($riwayat as $r)
                <tr>
                    <td class="px-6 py-3">{{ $r->waktu_mulai->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-3">{{ $r->komputer->nomor_komputer ?? '-' }}</td>
                    <td class="px-6 py-3 capitalize">{{ $r->jenis_penggunaan }}</td>
                    <td class="px-6 py-3">{{ $r->waktu_mulai->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $r->waktu_selesai?->format('H:i') ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $r->durasi_formatted }}</td>
                    <td class="px-6 py-3">
                        @if($r->is_active)
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Aktif</span>
                        @else
                            <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded-full text-xs">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500 py-4">
                        Belum ada riwayat penggunaan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($riwayat instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="mt-4">
            {{ $riwayat->onEachSide(1)->links('pagination::tailwind') }}
        </div>
    @endif
</div>
