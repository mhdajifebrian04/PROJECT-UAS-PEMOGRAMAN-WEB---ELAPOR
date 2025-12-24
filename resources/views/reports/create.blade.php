<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Laporan Pengaduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-8">
                
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Laporan</label>
                        <input type="text" name="title" class="w-full border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Apa yang ingin Anda laporkan?" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lokasi Kejadian</label>
                        <input type="text" name="location" class="w-full border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Sebutkan alamat atau nama tempat" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Detail</label>
                        <textarea name="description" rows="4" class="w-full border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Jelaskan secara rinci..." required></textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lampiran Bukti (Foto/Video)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="attachment" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                        <span>Upload file</span>
                                        <input id="attachment" name="attachment" type="file" class="sr-only">
                                    </label>
                                    <p class="pl-1 text-gray-500">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-400 text-center uppercase tracking-tighter">PNG, JPG, MP4 hingga 10MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
    <button type="submit" 
            style="background-color: #1e40af !important; color: #ffffff !important; padding: 12px 28px; border-radius: 10px; font-weight: 800; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 1px;">
        KIRIM LAPORAN
    </button>

    <a href="{{ route('reports.index') }}" class="text-sm font-bold text-gray-500 hover:text-red-600 underline">
        Batal
    </a>
</div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
