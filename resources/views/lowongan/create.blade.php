<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Lowongan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('lowongan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Posisi</label>
                        <input type="text" name="posisi" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Perusahaan</label>
                        <input type="text" name="perusahaan" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Lokasi Kerja</label>
                        <input type="text" name="lokasi_kerja" class="w-full rounded-md border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="w-full rounded-md border-gray-300"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Gaji (Opsional - Angka saja)</label>
                        <input type="number" name="gaji" class="w-full rounded-md border-gray-300">
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('lowongan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Simpan Lowongan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>