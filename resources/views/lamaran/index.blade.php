<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Lamaran Pekerjaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <table class="w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border">Nama Pelamar</th>
                            <th class="p-3 border">Posisi Lowongan</th>
                            <th class="p-3 border">Deskripsi Lamaran</th>
                            <th class="p-3 border">File CV</th>
                            <th class="p-3 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lamarans as $lamaran)
                        <tr>
                            <td class="p-3 border">{{ $lamaran->user->name }}</td>
                            <td class="p-3 border">{{ $lamaran->lowongan->posisi }}</td>
                            <td class="p-3 border">{{ $lamaran->deskripsi_lamaran }}</td>
                            <td class="p-3 border text-center">
                                <a href="{{ asset('storage/' . $lamaran->cv_file) }}" target="_blank" class="text-blue-600 font-bold underline">
                                    Lihat CV (PDF/DOC)
                                </a>
                            </td>
                            <td class="p-3 border text-center">
                                @if(auth()->user()->role == 'pelamar')
                                    <a href="{{ route('lamaran.edit', $lamaran->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded-md text-sm">Edit</a>
                                @endif

                                @if(auth()->user()->role == 'admin')
                                    <form action="{{ route('lamaran.destroy', $lamaran->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lamaran ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md text-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>