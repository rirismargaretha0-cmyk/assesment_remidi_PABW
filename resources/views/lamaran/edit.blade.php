<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Lamaran Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Form Update --}}
                <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- PENTING: Untuk proses update wajib pakai @method('PUT') --}}

                    <div class="mb-4">
                        <label for="lowongan_id" class="block font-medium text-sm text-gray-700">Pilih Lowongan Pekerjaan</label>
                        <select name="lowongan_id" id="lowongan_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach($lowongans as $lowongan)
                                <option value="{{ $lowongan->id }}" {{ $lamaran->lowongan_id == $lowongan->id ? 'selected' : '' }}>
                                    {{ $lowongan->posisi }} - {{ $lowongan->perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi_lamaran" class="block font-medium text-sm text-gray-700">Deskripsi Singkat Lamaran</label>
                        <textarea name="deskripsi_lamaran" id="deskripsi_lamaran" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ $lamaran->deskripsi_lamaran }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="cv_file" class="block font-medium text-sm text-gray-700">Ganti CV (Format: PDF, DOC, DOCX - Biarkan kosong jika tidak ingin ganti)</label>
                        <input type="file" name="cv_file" id="cv_file" class="block mt-1 w-full border border-gray-300 p-2 rounded-md shadow-sm" accept=".pdf,.doc,.docx">
                        <p class="text-sm text-gray-500 mt-1 italic text-blue-600">
                            File saat ini: <a href="{{ asset('storage/' . $lamaran->cv_file) }}" target="_blank">Klik untuk lihat CV lama</a>
                        </p>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('lamaran.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Batal</a>
                        <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>