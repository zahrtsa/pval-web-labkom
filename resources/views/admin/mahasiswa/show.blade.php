<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-user-circle mr-2"></i>
                {{ __('Detail Mahasiswa') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.mahasiswas.edit', $mahasiswa) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>
                <a href="{{ route('admin.mahasiswas.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-id-card mr-1"></i> NPM
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $mahasiswa->npm }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-user mr-1"></i> Nama Lengkap
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $mahasiswa->nama }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-building mr-1"></i> Jurusan
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->jurusan ?? '-' }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-envelope mr-1"></i> Email
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->user->email ?? '-' }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-check-circle mr-1"></i> Status
                            </dt>
                            <dd class="mt-1">
                                @if($mahasiswa->is_active)
                                    <span class="px-2 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-calendar-alt mr-1"></i> Terdaftar Sejak
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->created_at->format('d M Y, H:i') }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-clock mr-1"></i> Terakhir Update
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mahasiswa->updated_at->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
