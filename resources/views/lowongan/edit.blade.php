<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Lowongan: ') }} {{ $lowongan->posisi }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Posisi</label>
                        <input type="text" name="posisi" value="{{ $lowongan->posisi }}" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Perusahaan</label>
                        <input type="text" name="perusahaan" value="{{ $lowongan->perusahaan }}" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Lokasi Kerja</label>
                        <input type="text" name="lokasi_kerja" value="{{ $lowongan->lokasi_kerja }}" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" class="w-full rounded-md border-gray-300">{{ $lowongan->deskripsi }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Gaji</label>
                        <input type="number" name="gaji" value="{{ $lowongan->gaji }}" class="w-full rounded-md border-gray-300">
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('lowongan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Batal</a>
                        <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-md">Update Lowongan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>