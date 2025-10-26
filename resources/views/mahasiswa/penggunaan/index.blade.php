<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 flex items-center gap-2">
            <i class="fas fa-desktop text-indigo-600"></i>
            Penggunaan Komputer
        </h2>
    </x-slot>

    <div class="py-10 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- SweetAlert --}}
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire('Sukses', '{{ session('success') }}', 'success');
                });
            </script>
        @endif
        @if (session('warning'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire('Perhatian', '{{ session('warning') }}', 'warning');
                });
            </script>
        @endif

        <div class="bg-white border rounded-lg shadow p-6 space-y-4">
            <h3 class="text-lg font-semibold text-indigo-700 mb-3 flex gap-2 items-center">
                <i class="fas fa-play-circle"></i> Mulai Penggunaan Komputer
            </h3>
            <form method="POST" action="{{ route('mahasiswa.penggunaan.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf

                {{-- Jenis Penggunaan --}}
                <div>
                    <label class="block text-gray-600 text-sm font-medium mb-1">Jenis Penggunaan</label>
                    <select name="jenis_penggunaan" id="jenis_penggunaan" required
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="praktikum">Praktikum</option>
                        <option value="mandiri">Mandiri</option>
                    </select>
                </div>

                {{-- Jadwal Hari Ini --}}
                <div id="jadwal-field" class="col-span-2 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Jadwal Praktikum Hari Ini</label>
                    <select id="jadwalSelect" name="jadwal_praktikum_id"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Jadwal Hari Ini --</option>
                        @foreach ($jadwalHariIni as $jadwal)
                            <option value="{{ $jadwal->id }}">{{ $jadwal->mata_kuliah }} ({{ $jadwal->kelas }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Lab Praktikum --}}
                <div id="lab-field" class="col-span-1 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Lab</label>
                    <input type="text" id="lab_nama" readonly
                        class="w-full bg-gray-100 border-gray-300 rounded-md">
                </div>
                {{-- Komputer Praktikum --}}
                <div id="komputer-field" class="col-span-1 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Komputer</label>
                    <select name="komputer_id" id="komputerSelect"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Komputer --</option>
                    </select>
                </div>

                {{-- Pilihan Lab Mandiri --}}
                <div id="labmandiri-field" class="col-span-1 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Pilih Lab (Mandiri)</label>
                    <select id="labmandiriSelect"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Lab --</option>
                        @foreach($labs as $lab)
                            <option value="{{ $lab->id }}">{{ $lab->nama_lab }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="komputermandiri-field" class="col-span-1 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Pilih Komputer (Mandiri)</label>
                    <select name="komputer_id" id="komputermandiriSelect"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Komputer --</option>
                        @foreach($availableKomputers as $komp)
                            <option value="{{ $komp->id }}" data-lab="{{ $komp->lab_id }}">
                                {{ $komp->lab->nama_lab }} - {{ $komp->nomor_komputer }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Alasan Mandiri --}}
                <div id="alasan-field" class="col-span-2 hidden">
                    <label class="block text-gray-600 text-sm font-medium mb-1">Alasan Penggunaan</label>
                    <textarea name="alasan" rows="2"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Isi alasan jika bukan praktikum"></textarea>
                </div>

                <div class="col-span-2 flex justify-end">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-md flex items-center gap-2 transition">
                        <i class="fas fa-play"></i> Mulai
                    </button>
                </div>
            </form>
        </div>

        {{-- RIWAYAT --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                <i class="fas fa-history mr-1"></i> Riwayat Penggunaan Terakhir
            </h3>

            @if($riwayat->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-700">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Komputer</th>
                                <th class="px-4 py-2 text-left">Jenis</th>
                                <th class="px-4 py-2 text-left">Durasi</th>
                                <th class="px-4 py-2 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($riwayat as $r)
                                <tr>
                                    <td class="px-4 py-2">{{ $r->waktu_mulai->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-2">{{ $r->komputer->nomor_komputer ?? '-' }}</td>
                                    <td class="px-4 py-2 capitalize">{{ $r->jenis_penggunaan }}</td>
                                    <td class="px-4 py-2">{{ $r->durasi_formatted }}</td>
                                    <td class="px-4 py-2">{{ $r->status_label }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-600 italic text-sm">Belum ada riwayat penggunaan.</p>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const jenisSelect = document.getElementById('jenis_penggunaan');
        const jadwalField = document.getElementById('jadwal-field');
        const labField = document.getElementById('lab-field');
        const komputerField = document.getElementById('komputer-field');
        const alasanField = document.getElementById('alasan-field');
        const jadwalSelect = document.getElementById('jadwalSelect');
        const labInput = document.getElementById('lab_nama');
        const komputerSelect = document.getElementById('komputerSelect');
        const labMandiriField = document.getElementById('labmandiri-field');
        const komputerMandiriField = document.getElementById('komputermandiri-field');
        const labMandiriSelect = document.getElementById('labmandiriSelect');
        const komputerMandiriSelect = document.getElementById('komputermandiriSelect');

        jenisSelect.addEventListener('change', e => {
            const value = e.target.value;
            jadwalField.classList.add('hidden');
            labField.classList.add('hidden');
            komputerField.classList.add('hidden');
            alasanField.classList.add('hidden');
            labMandiriField.classList.add('hidden');
            komputerMandiriField.classList.add('hidden');

            if (value === 'praktikum') jadwalField.classList.remove('hidden');
            if (value === 'mandiri') {
                alasanField.classList.remove('hidden');
                labMandiriField.classList.remove('hidden');
            }
        });

        jadwalSelect.addEventListener('change', async e => {
            const id = e.target.value;
            if (!id) return;
            try {
                const res = await fetch(`{{ url('mahasiswa/get-lab') }}/${id}`);
                if (!res.ok) throw new Error(`Gagal: ${res.status}`);
                const data = await res.json();
                labField.classList.remove('hidden');
                komputerField.classList.remove('hidden');
                labInput.value = data.lab?.nama_lab ?? '-';
                komputerSelect.innerHTML = '<option value="">-- Pilih Komputer --</option>';
                data.komputers.forEach(k => {
                    komputerSelect.insertAdjacentHTML('beforeend', `<option value="${k.id}">${k.nomor_komputer}</option>`);
                });
            } catch (err) {
                Swal.fire('Error!', 'Gagal memuat data lab', 'error');
                console.error(err);
            }
        });

        labMandiriSelect?.addEventListener('change', e => {
            const labId = e.target.value;
            const allOptions = Array.from(komputerMandiriSelect.querySelectorAll('option[data-lab]'));
            komputerMandiriSelect.innerHTML = '<option value="">-- Pilih Komputer --</option>';
            allOptions.forEach(op => {
                if (op.dataset.lab === labId) komputerMandiriSelect.appendChild(op);
            });
            komputerMandiriField.classList.toggle('hidden', !labId);
        });
    </script>
</x-app-layout>
