<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Form Input Lamaran Pekerjaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Menampilkan Error Validasi jika ada --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-600 rounded-md">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- PENTING: Harus ada enctype="multipart/form-data" untuk upload file --}}
                <form action="{{ route('lamaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="lowongan_id" class="block font-medium text-sm text-gray-700">Pilih Lowongan Pekerjaan</label>
                        <select name="lowongan_id" id="lowongan_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required>
                            <option value="">-- Pilih Posisi --</option>
                            @foreach($lowongans as $lowongan)
                                <option value="{{ $lowongan->id }}">{{ $lowongan->posisi }} - {{ $lowongan->perusahaan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi_lamaran" class="block font-medium text-sm text-gray-700">Deskripsi Singkat Lamaran</label>
                        <textarea name="deskripsi_lamaran" id="deskripsi_lamaran" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" placeholder="Jelaskan mengapa Anda melamar posisi ini..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="cv_file" class="block font-medium text-sm text-gray-700">Upload CV (Format: PDF, DOC, DOCX - Maks 2MB)</label>
                        <input type="file" name="cv_file" id="cv_file" class="block mt-1 w-full border border-gray-300 p-2 rounded-md shadow-sm" accept=".pdf,.doc,.docx" required>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('lamaran.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition">Batal</a>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                            Kirim Lamaran Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>