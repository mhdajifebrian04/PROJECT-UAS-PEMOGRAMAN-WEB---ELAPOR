<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2rem] border border-gray-100">
                <div class="p-10">
                    <h3 class="text-2xl font-black text-gray-800 mb-2">Edit Laporan Anda</h3>
                    <p class="text-gray-500 mb-8 font-medium">Perbarui informasi laporan yang telah Anda kirimkan.</p>

                    <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Judul Laporan</label>
                            <input type="text" name="title" value="{{ old('title', $report->judul) }}" 
                                class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition duration-200" 
                                placeholder="Contoh: Lampu Jalan Mati">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Lokasi Kejadian</label>
                            <input type="text" name="location" value="{{ old('location', $report->lokasi) }}" 
                                class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition duration-200" 
                                placeholder="Sebutkan alamat atau nama tempat">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Deskripsi Detail</label>
                            <textarea name="description" rows="4" 
                                class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition duration-200" 
                                placeholder="Jelaskan secara rinci kejadiannya...">{{ old('description', $report->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-8">
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Lampiran Bukti (Foto/Video)</label>
                            
                            @if($report->file_pendukung)
                                <div class="mb-4 p-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-xs font-bold text-blue-600 uppercase tracking-tighter">File Saat Ini:</p>
                                        <p class="text-sm text-blue-800 truncate max-w-xs">{{ $report->file_pendukung }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-blue-400 transition-colors duration-300 bg-gray-50">
                                <input type="file" name="attachment" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <div class="space-y-2">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="text-sm text-gray-600">
                                        <span class="font-bold text-blue-600">Pilih file baru</span> atau drag and drop
                                    </div>
                                    <p class="text-xs text-gray-400 italic">PNG, JPG, JPEG atau MP4 (Kosongkan jika tidak ingin ganti)</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition duration-200">
                                BATAL
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-10 rounded-2xl shadow-lg shadow-blue-200 transform hover:-translate-y-1 transition duration-200 uppercase tracking-widest text-sm">
                                UPDATE LAPORAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
